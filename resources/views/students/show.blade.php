@extends('layout')

@section('title', 'Student Profile')

@section('content')
    <h1>Student Profile</h1>
    
    <x-card title="Personal Information">
        <div><strong>Name:</strong> John Doe</div>
        <div><strong>Email:</strong> john.doe@example.com</div>
        <div><strong>Course:</strong> Computer Science</div>
        <div><strong>Year Level:</strong> 3rd Year</div>
    </x-card>
    
    <x-button href="{{ url('/students') }}" variant="primary">
        Back to Student List
    </x-button>
@endsection