<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chỉnh sửa User: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Thông tin cơ bản -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Thông tin cơ bản</h3>
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Họ tên <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name"
                                    value="{{ old('name', $user->name) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $user->email) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Gán vai trò -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Vai trò (Roles)
                            </label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border border-gray-200 rounded-md p-4">
                                @php
                                    $userRoleIds = $user->roles->pluck('id')->toArray();
                                @endphp
                                @forelse ($roles as $role)
                                    <div class="flex items-start">
                                        <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                            id="role_{{ $role->id }}"
                                            {{ in_array($role->id, old('roles', $userRoleIds)) ? 'checked' : '' }}
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="role_{{ $role->id }}" class="ml-2 text-sm text-gray-700">
                                            <div class="font-medium">{{ $role->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $role->permissions->count() }} quyền
                                            </div>
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-gray-500">Chưa có vai trò nào</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Gán quyền trực tiếp -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Quyền trực tiếp (Direct Permissions)
                            </label>
                            <div
                                class="grid grid-cols-2 md:grid-cols-3 gap-4 max-h-64 overflow-y-auto border border-gray-200 rounded-md p-4">
                                @php
                                    $userPermissionIds = $user->permissions->pluck('id')->toArray();
                                @endphp
                                @forelse ($permissions as $permission)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                            id="perm_{{ $permission->id }}"
                                            {{ in_array($permission->id, old('permissions', $userPermissionIds)) ? 'checked' : '' }}
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="perm_{{ $permission->id }}" class="ml-2 text-sm text-gray-700">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-gray-500">Chưa có quyền nào</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded">
                                Cập nhật
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900">
                                Quay lại
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lịch sử đăng nhập -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">10 lần đăng nhập gần nhất</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Thời
                                        gian</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Trạng
                                        thái</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Lý do
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($loginAudits as $audit)
                                    <tr class="{{ $audit->status === 'failed' ? 'bg-red-50' : '' }}">
                                        <td class="px-4 py-2 text-sm text-gray-900">
                                            {{ $audit->created_at->format('d/m/Y H:i:s') }}
                                        </td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $audit->ip_address }}</td>
                                        <td class="px-4 py-2 text-sm">
                                            @if ($audit->status === 'success')
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Thành công
                                                </span>
                                            @else
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Thất bại
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $audit->reason ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">Chưa có lịch sử
                                            đăng nhập</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
