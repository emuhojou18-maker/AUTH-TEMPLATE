<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data User
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="alert alert-primary">
                    <a href="" class="btn btn-success"><i class="bi bi-plus me-2"></class></i>Tambah Data</a>

                    <a href="" class="btn btn-warning"><i class="bi bi-printer me-2"></class></i>Print</a>
                </div>
                <div class="p-6 text-gray-900">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Name</td>
                                <td>Email</td>
                                <td>Role</td>
                                <td>Option</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ( $user as $u )
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $u['name'] }}</td>
                                    <td>{{ $u['email'] }}</td>
                                    <td>{{ $u['role'] }}</td>
                                    <td>
                                        <a href="" class="btn btn-primary"><i class="bi bi-pen me-2"></i>Edit</a>
                                        <a href="" class="btn btn-danger"><i class="bi bi-trash me-2"></i>Delete</a>

                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
