@extends('layouts.admin-layout')

@section('content')
<div class="container mt-4">
    <h2>Doctors</h2>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary mb-3">Add Doctor</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Specialization</th>
                <th>Degree</th>
                <th>Contact</th>
                <th>Department</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($doctors as $doctor)
                <tr>
                    <td>{{ $doctor->id }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialization }}</td>
                    <td>{{ $doctor->degree }}</td>
                    <td>{{ $doctor->contact }}</td>
                    <td>{{ $doctor->department->name ?? 'N/A' }}</td>
                    <td>
                        <img src="{{ asset('uploads/doctors/' . $doctor->image) }}" width="70" alt="{{ $doctor->name }}">
                    </td>
                    <td>
                        <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
