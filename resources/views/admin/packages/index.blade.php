@extends('admin.app')

@section('admin_content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-4">Packages</h2>
            <a href="{{ route('packages.create') }}" class="btn btn-primary">Add New Package</a>
        </div>
        <table class="table table-striped">
            <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($packages as $package)
                <tr>
                    <th scope="row">{{ $package->id }}</th>
                    <td>{{ $package->name }}</td>
                    <td>{{ $package->price }}</td>
                    <td>
                        <a href="{{ route('packages.edit', $package->id) }}" class="btn btn-primary">Edit</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
