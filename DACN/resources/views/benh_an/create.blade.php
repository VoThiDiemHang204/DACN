<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Thêm bệnh án</h2>
    </x-slot>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" enctype="multipart/form-data" action="{{ route(auth()->user()->role==='admin' ? 'admin.benhan.store' : 'doctor.benhan.store') }}">
            @include('benh_an._form')
        </form>
    </div>
</x-app-layout>