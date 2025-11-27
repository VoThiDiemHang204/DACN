<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Sửa bệnh án</h2>
    </x-slot>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" enctype="multipart/form-data" action="{{ route(auth()->user()->role==='admin' ? 'admin.benhan.update' : 'doctor.benhan.update', $record) }}">
            @method('PUT')
            @include('benh_an._form', ['record' => $record])
        </form>
    </div>
</x-app-layout>