<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Hồ sơ bệnh án
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('status'))
        <div class="mb-3 text-green-700">{{ session('status') }}</div>
        @endif

        <!-- THÊM: bộ lọc -->
        <form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-5 gap-3">
            <input class="border rounded px-3 py-2 md:col-span-2" type="text" name="q" value="{{ request('q') }}" placeholder="Từ khóa tiêu đề/triệu chứng/chẩn đoán...">
            <input class="border rounded px-3 py-2" type="date" name="from" value="{{ request('from') }}">
            <input class="border rounded px-3 py-2" type="date" name="to" value="{{ request('to') }}">
            @if(auth()->user()->role === 'admin')
            <input class="border rounded px-3 py-2" type="number" name="patient_id" value="{{ request('patient_id') }}" placeholder="ID bệnh nhân">
            @endif
            <button class="px-3 py-2 bg-gray-700 text-black rounded">Lọc</button>
        </form>
        <!-- Hết bộ lọc -->

        @can('create', App\Models\BenhAn::class)
        <a href="{{ route(auth()->user()->role === 'admin' ? 'admin.benhan.create' : 'doctor.benhan.create') }}"
            class="inline-block px-3 py-2 bg-blue-600 text-black rounded mb-3">Thêm bệnh án</a>
        @endcan

        <div class="bg-white dark:bg-gray-800 shadow sm:rounded">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">Ngày khám</th>
                        <th class="px-4 py-2 text-left">Tiêu đề</th>
                        <th class="px-4 py-2 text-left">Bệnh nhân</th>
                        <th class="px-4 py-2 text-left">Bác sĩ</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($records as $r)
                    <tr>
                        <td class="px-4 py-2">{{ $r->ngay_kham->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ $r->tieu_de }}</td>
                        <td class="px-4 py-2">{{ $r->benhNhan->name ?? $r->user_id }}</td>
                        <td class="px-4 py-2">{{ $r->bacSi->ho_ten ?? $r->bac_si_id }}</td>
                        <td class="px-4 py-2 text-right">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route(in_array(auth()->user()->role,['admin','doctor']) ? (auth()->user()->role.'.benhan.show') : 'patient.benhan.show', $r) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-eye"></i> Xem
                                </a>
                                @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                                    <a href="{{ route(auth()->user()->role.'.benhan.edit', $r) }}"
                                        class="text-green-600 hover:text-green-800">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $records->links() }}</div>
    </div>
</x-app-layout>