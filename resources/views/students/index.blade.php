@extends('layout')

@section('title', 'Student List')

@section('page-title', 'Student List')

@section('content')
    <div style="margin-bottom: 1rem; text-align: right;">
        <a href="{{ url('/students/create') }}" class="btn btn-success">+ Add New Student</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>John Doe</td>
                <td>Computer Science</td>
                <td>3rd Year</td>
                <td>
                    <x-action-buttons 
                        viewUrl="{{ url('/students/1') }}" 
                        editUrl="{{ url('/students/1/edit') }}"
                    />
                </td>
            </tr>
            <tr>
                <td>Jane Smith</td>
                <td>Information Technology</td>
                <td>2nd Year</td>
                <td>
                    <x-action-buttons 
                        viewUrl="{{ url('/students/2') }}" 
                        editUrl="{{ url('/students/2/edit') }}"
                    />
                </td>
            </tr>
            <tr>
                <td>Mike Johnson</td>
                <td>Computer Engineering</td>
                <td>4th Year</td>
                <td>
                    <x-action-buttons 
                        viewUrl="{{ url('/students/3') }}" 
                        editUrl="{{ url('/students/3/edit') }}"
                    />
                </td>
            </tr>
            <tr>
                <td>Sarah Williams</td>
                <td>Data Science</td>
                <td>1st Year</td>
                <td>
                    <x-action-buttons 
                        viewUrl="{{ url('/students/4') }}" 
                        editUrl="{{ url('/students/4/edit') }}"
                    />
                </td>
            </tr>
        </tbody>
    </table>
@endsection