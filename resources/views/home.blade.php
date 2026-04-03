@extends('layout')

@section('title', 'Home')

@section('content')
    <h1>Welcome to the Student Portal</h1>
    
    <x-card title="About the System">
        <p>The Student Portal is a comprehensive system designed to manage student information efficiently.</p>
    </x-card>
    
    <x-card title="Features">
        <ul>
            <li>View complete list of students</li>
            <li>Add new students to the system</li>
            <li>Edit existing student information</li>
        </ul>
    </x-card>
    
    <div style="text-align: center;">
        <x-button href="{{ url('/students') }}" variant="primary">
            View Student List
        </x-button>
    </div>
@endsection