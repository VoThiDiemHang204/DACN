<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <i class="bi bi-clock-history"></i> Lịch sử thay đổi Bệnh án
            </h2>
            <a href="{{ route($role . '.benhan.show', $benhAn) }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        {{-- Thông tin bệnh án --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow mb-4">
            <h3 class="font-semibold text-lg mb-2">Thông tin Bệnh án</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div><strong>Mã BA:</strong> #{{ $benhAn->id }}</div>
                <div><strong>Tiêu đề:</strong> {{ $benhAn->tieu_de }}</div>
                <div><strong>Ngày khám:</strong> {{ $benhAn->ngay_kham->format('d/m/Y') }}</div>
                <div><strong>Bệnh nhân:</strong> {{ $benhAn->benhNhan->name ?? 'N/A' }}</div>
                <div><strong>Bác sĩ:</strong> {{ $benhAn->bacSi->ho_ten ?? 'N/A' }}</div>
            </div>
        </div>

        {{-- Audit logs --}}
        <div class="bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
            <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600">
                <h3 class="font-semibold text-lg">
                    <i class="bi bi-list-ul"></i> Lịch sử thay đổi ({{ $audits->total() }} bản ghi)
                </h3>
            </div>

            @if($audits->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Thời gian
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Hành động
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Người thực hiện
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Chi tiết thay đổi
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    IP / User Agent
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($audits as $audit)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                                        {{ $audit->created_at->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            @if($audit->action === 'created') bg-green-100 text-green-800
                                            @elseif($audit->action === 'updated') bg-blue-100 text-blue-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ $audit->action_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($audit->user)
                                            <div class="font-medium">{{ $audit->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $audit->user->email }}</div>
                                        @else
                                            <span class="text-gray-400 italic">System</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm max-w-md">
                                        @if($audit->action === 'created' && $audit->new_values)
                                            <details class="cursor-pointer">
                                                <summary class="text-blue-600 hover:text-blue-800">
                                                    Xem dữ liệu tạo mới
                                                </summary>
                                                <pre class="mt-2 p-2 bg-gray-100 dark:bg-gray-700 rounded text-xs overflow-auto max-h-40">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </details>
                                        @elseif($audit->action === 'updated' && $audit->old_values && $audit->new_values)
                                            <details class="cursor-pointer">
                                                <summary class="text-blue-600 hover:text-blue-800">
                                                    Xem các trường đã thay đổi
                                                </summary>
                                                <div class="mt-2 space-y-2 text-xs">
                                                    @foreach($audit->new_values as $key => $newVal)
                                                        @if(isset($audit->old_values[$key]) && $audit->old_values[$key] != $newVal)
                                                            <div class="p-2 bg-gray-100 dark:bg-gray-700 rounded">
                                                                <div class="font-semibold text-gray-700 dark:text-gray-300">{{ $key }}:</div>
                                                                <div class="text-red-600">- Cũ: {{ $audit->old_values[$key] ?? 'null' }}</div>
                                                                <div class="text-green-600">+ Mới: {{ $newVal ?? 'null' }}</div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </details>
                                        @elseif($audit->action === 'deleted' && $audit->old_values)
                                            <details class="cursor-pointer">
                                                <summary class="text-blue-600 hover:text-blue-800">
                                                    Xem dữ liệu đã xóa
                                                </summary>
                                                <pre class="mt-2 p-2 bg-gray-100 dark:bg-gray-700 rounded text-xs overflow-auto max-h-40">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </details>
                                        @elseif(isset($audit->new_values['description']))
                                            {{-- BỔ SUNG: Hiển thị description cho action đặc biệt --}}
                                            <div class="text-gray-700 dark:text-gray-300">
                                                <i class="bi bi-info-circle text-blue-500"></i>
                                                {{ $audit->new_values['description'] }}
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">Không có dữ liệu</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-500">
                                        <div>{{ $audit->ip_address ?? 'N/A' }}</div>
                                        <div class="truncate max-w-xs" title="{{ $audit->user_agent }}">
                                            {{ Str::limit($audit->user_agent, 30) }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4 bg-gray-50 dark:bg-gray-700">
                    {{ $audits->links() }}
                </div>
            @else
                <div class="p-8 text-center text-gray-500">
                    <i class="bi bi-inbox text-4xl"></i>
                    <p class="mt-2">Chưa có lịch sử thay đổi nào</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
