@extends('layout')

@section('title', 'Edit Student')

@section('page-title', 'Edit Student Information')

@section('content')
    <form action="#" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="John Doe" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="john.doe@example.com" required>
        </div>
        
        <div class="form-group">
            <label for="course">Course</label>
            <select id="course" name="course" required>
                <option value="Computer Science" selected>Computer Science</option>
                <option value="Information Technology">Information Technology</option>
                <option value="Computer Engineering">Computer Engineering</option>
                <option value="Data Science">Data Science</option>
                <option value="Information Systems">Information Systems</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="year_level">Year Level</label>
            <select id="year_level" name="year_level" required>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year" selected>3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>
        </div>
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-success">Update Student</button>
            <a href="{{ url('/students') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection