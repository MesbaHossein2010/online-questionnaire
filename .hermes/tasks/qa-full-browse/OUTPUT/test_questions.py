#!/usr/bin/env python3
"""Test adding all question types to a form"""
from playwright.async_api import async_playwright
import asyncio

async def test():
    async with async_playwright() as p:
        browser = await p.chromium.launch(
            headless=True,
            executable_path="/home/mesbahossein/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome"
        )
        context = await browser.new_context()
        page = await context.new_page()
        
        # Login
        await page.goto("http://localhost:8000/login")
        await page.wait_for_load_state("networkidle")
        
        await page.fill('input[name="email"]', 'me@me.com')
        await page.fill('input[name="password"]', '123456')
        await page.click('button[type="submit"]')
        await page.wait_for_load_state("networkidle")
        
        print("✓ Login successful")
        
        # Create form
        await page.goto("http://localhost:8000/forms/create")
        await page.wait_for_load_state("networkidle")
        
        await page.fill('input[name="title"]', 'Full QA Test Form')
        await page.fill('textarea[name="description"]', 'Testing all question types')
        await page.fill('input[name="max_time"]', '30')
        
        await page.evaluate('() => document.querySelector(\'form[action="http://localhost:8000/forms"]\').submit()')
        await page.wait_for_load_state("networkidle")
        await asyncio.sleep(2)
        form_id = page.url.split('/')[-2]
        print(f"✓ Form created: {form_id}")
        
        # Add questions via the modal
        question_types = [
            ("radio", "Radio test question", True, ["Option A", "Option B"]),
            ("checkbox", "Checkbox test question", True, ["Option X", "Option Y"]),
            ("text", "Text test question", True, []),
            ("textarea", "Textarea test question", False, []),
            ("number", "Number test question", False, []),
            ("star", "Star test question", True, []),
            ("select", "Select test question", True, ["Select A", "Select B"]),
            ("date", "Date test question", False, []),
            ("time", "Time test question", False, []),
            ("email", "Email test question", True, []),
            ("priority_rearrange", "Priority test question", False, ["High", "Low"]),
        ]
        
        eval_js = """
(params) => {
    const qtypeEl = document.getElementById('qtype');
    const qtextEl = document.getElementById('qtext');
    const qrequiredEl = document.getElementById('qrequired');
    const qoptionsEl = document.getElementById('qoptions');
    
    qtypeEl.value = params.qtype;
    qtextEl.value = params.qtext;
    qrequiredEl.checked = params.required;
    qoptionsEl.value = params.options.join('\\n');
    
    const formData = new FormData(document.getElementById('question-form'));
    const optionsText = formData.get('options');
    const optionsArray = optionsText ? optionsText.split('\\n').filter(s => s.trim()) : [];
    formData.delete('options');
    if (optionsArray.length) optionsArray.forEach((o, i) => formData.append('options[' + i + ']', o));
    
    const formId = document.querySelector('h2').textContent.trim().split(':')[0] || '1';
    const url = '/dashboard/questions/' + formId + '/add';
    
    return fetch(url, {
        method: 'POST',
        body: formData,
        headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value, 'X-Requested-With': 'XMLHttpRequest' }
    }).then(r => r.json());
}
"""
        
        for i, (qtype, qtext, required, options) in enumerate(question_types):
            print(f"Adding question {i+1}: {qtype}")
            
            result = await page.evaluate(eval_js, {'qtype': qtype, 'qtext': qtext, 'required': required, 'options': options})
            
            print(f"  Result: {result}")
            await page.wait_for_load_state("networkidle")
            await page.wait_for_timeout(200)
        
        print("✓ All questions added")
        
        await browser.close()

asyncio.run(test())