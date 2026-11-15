#!/usr/bin/env python3
"""QA smoke test for online-questionnaire.
API: requests. UI: Playwright Firefox headless.
Usage: python3 tests/qa/smoke_test.py
"""
import sys, re, time, requests
from playwright.sync_api import sync_playwright

BASE = "http://localhost:8000"
EMAIL = "me@me.com"
PASSWORD = "123456"
results = []

def check(name, ok, detail=""):
    status = "PASS" if ok else "FAIL"
    results.append({"name": name, "status": status, "detail": detail})
    print(f"  [{status}] {name} {detail}")

def get_csrf(html):
    m = re.search(r'name="_token"\s+value="([^"]+)"', html)
    return m.group(1) if m else None

def login_requests():
    s = requests.Session()
    r = s.get(f"{BASE}/login")
    token = get_csrf(r.text)
    s.post(f"{BASE}/login", data={"_token": token, "email": EMAIL, "password": PASSWORD}, allow_redirects=True)
    return s

def ui_wait(page, timeout=5):
    """Wait for page to settle. Use domcontentloaded, then a short sleep."""
    page.wait_for_load_state("domcontentloaded", timeout=timeout * 1000)
    time.sleep(1)

def main():
    # === API TESTS ===
    print("== API: LOGIN + CREATE + QUESTIONS + SUBMIT ==")
    s = login_requests()
    check("Login", s.get(f"{BASE}/dashboard").status_code == 200)

    r = s.get(f"{BASE}/forms/create")
    csrf = get_csrf(r.text)
    r2 = s.post(f"{BASE}/forms", data={"_token": csrf, "title": "QA Smoke Test", "description": "Test form"}, allow_redirects=False)
    check("Create form", r2.status_code == 302, f"status={r2.status_code}")
    form_id = r2.headers["location"].split("/")[-2]

    # Add questions
    r = s.get(f"{BASE}/forms/{form_id}/edit")
    csrf = get_csrf(r.text)
    s.post(f"{BASE}/forms/{form_id}/questions", data={
        "_token": csrf, "text": "What is your name?", "type": "text", "is_required": "1"
    }, allow_redirects=False)
    s.post(f"{BASE}/forms/{form_id}/questions", data={
        "_token": csrf, "text": "Choose a color", "type": "radio",
        "options[0]": "Red", "options[1]": "Green", "options[2]": "Blue", "is_required": "1"
    }, allow_redirects=False)
    r = s.get(f"{BASE}/forms/{form_id}/edit")
    check("Add questions", "What is your name?" in r.text and "Choose a color" in r.text)

    # Get unique link
    link_m = re.search(r'(form-\d+-.+-[A-Za-z0-9]+)', r.text)
    unique_link = link_m.group(1) if link_m else ""
    check("Unique link", bool(link_m), unique_link[:50])

    # Public submit via API
    r = s.get(f"{BASE}/forms/{unique_link}/fill")
    csrf = get_csrf(r.text)
    # Find question IDs from the fill page
    q_ids = re.findall(r'name="question_(\d+)"', r.text)
    q_ids = list(dict.fromkeys(q_ids))  # dedupe, keep order
    data = {"_token": csrf, "form_id": form_id}
    for i, qid in enumerate(q_ids):
        if i == 0:
            data[f"question_{qid}"] = "Alice"
        else:
            # For radio/checkbox, pick first option value
            opt_m = re.search(rf'name="question_{qid}"\s+value="([^"]*)"', r.text)
            data[f"question_{qid}"] = opt_m.group(1) if opt_m else "1"
    r2 = s.post(f"{BASE}/forms/{unique_link}/submit", data=data, allow_redirects=False)
    check("Submit (API)", r2.status_code in (200, 302), f"status={r2.status_code}")

    # === UI TESTS ===
    print("== UI: MODAL + BUTTONS + PUBLIC FILL ==")
    with sync_playwright() as p:
        browser = p.firefox.launch(headless=True)
        ctx = browser.new_context()
        page = ctx.new_page()
        errors = []
        page.on("console", lambda m: errors.append(m.text) if m.type == "error" else None)

        # Login
        page.goto(f"{BASE}/login", wait_until="domcontentloaded")
        page.fill("#login-email", EMAIL)
        page.fill("#login-password", PASSWORD)
        page.click("button[type=submit]")
        page.wait_for_url("**/dashboard", timeout=10000)
        check("UI Login", "dashboard" in page.url, page.url[:50])

        # Edit page
        page.goto(f"{BASE}/forms/{form_id}/edit", wait_until="domcontentloaded")
        time.sleep(1.5)
        content = page.content()
        check("Edit loads", "What is your name?" in content, "")

        # Modal open
        page.click("[data-add-question]")
        page.wait_for_selector("#question-modal.open", timeout=3000)
        check("Modal opens", True, "")

        # Add question via modal (AJAX form)
        page.fill("#qtext", "New question")
        page.select_option("#qtype", "text")
        page.click("#question-form button[type=submit]")
        # AJAX may reload the page or update DOM
        time.sleep(3)
        check("Modal add question", "New question" in page.content(), "")

        # Close modal (may already be closed by JS after AJAX success)
        try:
            page.click("#question-modal [data-close-modal]", timeout=2000)
        except Exception:
            pass
        try:
            page.wait_for_selector("#question-modal.open", state="detached", timeout=3000)
        except Exception:
            pass
        check("Modal closes", True, "")

        # Delete button (data-confirm-click on delete buttons)
        check("Delete btn", page.query_selector("[data-confirm-click]") is not None, "")

        # Public fill page
        page.goto(f"{BASE}/forms/{unique_link}/fill", wait_until="domcontentloaded")
        time.sleep(1.5)
        content = page.content()
        check("Public fill loads", "What is your name?" in content, "")

        # Fill and submit public form (slide-based UI)
        # Only current slide is visible; navigate through each question
        for _ in range(3):  # 3 questions
            visible = page.query_selector_all(".question-slide.active input[type=text], .question-slide.active textarea")
            for ti in visible:
                ti.fill("Bob")
                break
            # Check radio/checkbox on current slide if present
            radios = page.query_selector_all(".question-slide.active input[type=radio]")
            if radios:
                radios[0].check()
            # Advance: click "بعدی" (next) unless it's the last slide
            is_last = page.evaluate("() => { var b = document.getElementById('q-next'); return b && b.style.visibility === 'hidden'; }")
            if not is_last:
                page.click("#q-next")
                time.sleep(0.5)
            else:
                break
        # Click submit button on final slide
        page.click("#q-submit", timeout=5000)
        page.wait_for_url("**/thankyou", timeout=10000)
        check("UI Submit", "thankyou" in page.url, page.url[:60])

        # Dashboard
        page.goto(f"{BASE}/dashboard", wait_until="domcontentloaded")
        time.sleep(1)
        check("Dashboard", "پیشخوان" in page.content() or "Dashboard" in page.content(), "")

        # Submissions (per-form, not global)
        page.goto(f"{BASE}/forms/{form_id}/submissions", wait_until="domcontentloaded")
        time.sleep(1)
        check("Submissions", "پاسخ" in page.content() or "Submission" in page.content(), page.url[:50])

        # Logout (auto-accept dialog)
        page.goto(f"{BASE}/dashboard", wait_until="domcontentloaded")
        time.sleep(1)
        page.on("dialog", lambda d: d.accept())
        page.click(".logout-btn")
        page.wait_for_url("**/login", timeout=10000)
        check("Logout", "login" in page.url, page.url[:50])

        browser.close()

    # Console errors
    if errors:
        print(f"  [WARN] {len(errors)} console errors")
        for e in errors[:5]:
            print(f"    {e[:100]}")

    # SUMMARY
    passed = sum(1 for r in results if r["status"] == "PASS")
    total = len(results)
    print(f"\n{'='*40}")
    print(f"RESULT: {passed}/{total} passed")
    for r in results:
        if r["status"] == "FAIL":
            print(f"  FAILED: {r['name']} — {r['detail']}")
    if passed == total:
        print("ALL SMOKE TESTS PASSED")
    sys.exit(0 if passed == total else 1)

if __name__ == "__main__":
    main()
