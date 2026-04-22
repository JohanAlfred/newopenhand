@extends('layouts.app')
@section('title', 'Expense Categories')
@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Expense Categories</span>
        <form action="{{ route('master.expense-categories.store') }}" method="post" style="display:flex;gap:10px;">
            @csrf
            <input type="text" name="name" placeholder="Category Name" required>
            <button type="submit" class="btn btn-success btn-sm">Add</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">No categories found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $categories->links() }}</div>
</div>
@endsection
