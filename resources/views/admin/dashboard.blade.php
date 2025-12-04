@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <a href="{{ route('admin.users.index') }}"
           class="block bg-indigo-100 hover:bg-indigo-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">User Management</h2>
            <p class="text-gray-700 text-sm">Add, edit, or delete user accounts.</p>
        </a>

        <a href="{{ route('admin.produk.index') }}"
           class="block bg-yellow-100 hover:bg-yellow-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Products</h2>
            <p class="text-gray-700 text-sm">Manage games and stock available in the store.</p>
        </a>

        <a href="{{ route('admin.kategori.index') }}"
           class="block bg-pink-100 hover:bg-pink-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Categories</h2>
            <p class="text-gray-700 text-sm">Organize game categories for easier browsing.</p>
        </a>

        <a href="{{ route('admin.transactions.index') }}"
           class="block bg-blue-100 hover:bg-blue-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Transactions</h2>
            <p class="text-gray-700 text-sm">Manage payments, proof of transfer, and order confirmation.</p>
        </a>
    </div>
</div>

<script>
    Swal.fire({
        title: 'Welcome, Admin!',
        text: 'You have successfully logged into the dashboard.',
        icon: 'success',
        confirmButtonText: 'Continue'
    });
</script>
@endsection