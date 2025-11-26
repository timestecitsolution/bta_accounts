@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Investors</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('investors.create') }}" class="btn btn-success">Add Investor</a>
    </div>

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, email, phone, company...">
            <button class="btn btn-outline-secondary">Search</button>
        </div>
    </form>

    @if($investors->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Company</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Assigned Employee?</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($investors as $investor)
                <tr>
                    <td>{{ $investor->id }}</td>
                    <td><a href="{{ route('investors.show', $investor) }}">{{ $investor->name }}</a></td>
                    <td>{{ $investor->company }}</td>
                    <td>{{ $investor->phone }}</td>
                    <td>{{ $investor->email }}</td>
                    <td>{{ $investor->assigned_employee_from_investor ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('investors.edit', $investor) }}" class="btn btn-sm btn-primary">Edit</a>

                        <form action="{{ route('investors.destroy', $investor) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $investors->links() }}
    @else
        <p>No investors found.</p>
    @endif
</div>
@endsection
