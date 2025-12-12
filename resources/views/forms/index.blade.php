<!-- resources/views/forms/index.blade.php -->
@extends('layouts.app')

@section('title', 'Forms')
@section('header', 'Forms')

@section('content')
    <a href="{{ route('dashboard.forms.create') }}"
       style="display:inline-block;margin-bottom:1rem;padding:0.5rem 1rem;background:#4caf50;color:#fff;border-radius:6px;text-decoration:none;transition:0.3s;">+
        Create New Form</a>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Form Name</th>
            <th>Slug</th>
            <th>Submission total</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <!-- Example row, replace with foreach loop -->
        @foreach($forms as $form)
            <tr>
                <td>1</td>
                <td>Sample Form</td>
                <td>sample-form</td>
                <td>50</td>
                <td>
                    <a href="{{ route('dashboard.forms.edit', ['id'=>1]) }}" style="color:#4caf50;margin-right:0.5rem;">Edit</a>
                    <form method="POST" action="{{ route('dashboard.forms.delete', ['id'=>1]) }}"
                          style="display:inline;">
                        @csrf
                        <button type="submit" style="background:none;border:none;color:#f44336;cursor:pointer;">Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
