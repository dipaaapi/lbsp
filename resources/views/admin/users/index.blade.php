<x-layouts.authenticated title="User Accounts Management - Barangay LBSP">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="{ editModal: false, selectedUser: {} }">
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg font-semibold text-xs">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg font-semibold text-xs">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page Header -->
        <div class="dynamic-card-bg p-6 rounded-xl shadow-xs border border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-black dynamic-primary-text">👥 User Accounts Directory</h1>
                    <span class="px-3 py-1 bg-blue-600 text-white font-extrabold text-xs rounded-full shadow-2xs">
                        Total: {{ $totalAccountCount }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-1">Pamahalaan ang mga rehistradong mamamayan, opisyal, at mga permiso sa portal.</p>
            </div>
            
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-600 hover:text-gray-900 underline">
                &larr; Return to Dashboard
            </a>
        </div>

        <!-- Accounts Data Table -->
        <div class="dynamic-card-bg rounded-xl shadow-xs border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-gray-50 border-b border-gray-200 uppercase font-black text-gray-600 tracking-wider">
                        <tr>
                            <th class="p-4">User</th>
                            <th class="p-4">Contact & Location</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">Delegated Authority</th>
                            <th class="p-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $u)
                            @php
                                $isDev = $u->role === 'developer';
                                $isAdmin = $u->role === 'admin';
                                $currentUser = auth()->user();
                                
                                // Protection Rules:
                                $canEditThisUser = true;
                                if ($isDev && $currentUser->id !== $u->id) $canEditThisUser = false;
                                if ($isAdmin && $currentUser->role === 'admin' && $currentUser->id !== $u->id) $canEditThisUser = false;
                                if (($isDev || $isAdmin) && $currentUser->can_manage_users && !in_array($currentUser->role, ['developer', 'admin'])) $canEditThisUser = false;
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="p-4 font-bold text-gray-900">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center font-black dynamic-primary-text">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="block font-extrabold text-sm">{{ $u->name }}</span>
                                            <span class="text-[11px] text-gray-500 font-normal">{{ $u->email }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <span class="block font-semibold">{{ $u->contact_number ?? 'N/A' }}</span>
                                    <span class="text-gray-500">{{ $u->purok_zone ?? 'N/A' }}</span>
                                </td>

                                <td class="p-4">
                                    @if($isDev)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-purple-100 text-purple-900 border border-purple-300">
                                            👑 MASTER DEVELOPER
                                        </span>
                                    @elseif($isAdmin)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">
                                            🏛️ CHAIRMAN (ADMIN)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800 border uppercase">
                                            {{ $u->role }}
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    @if($u->can_manage_users)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            ✓ Account Manager
                                        </span>
                                    @else
                                        <span class="text-gray-400 font-normal">—</span>
                                    @endif
                                </td>

                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($canEditThisUser)
                                            <!-- Edit Button -->
                                            <button @click="selectedUser = {{ json_encode($u) }}; editModal = true" class="px-3 py-1.5 bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 rounded-lg font-bold text-xs cursor-pointer" title="Edit User">
                                                ✏️ Edit
                                            </button>

                                            <!-- Delete Button (Only for Non-Admin & Non-Dev) -->
                                            @if(!$isDev && !$isAdmin && $currentUser->id !== $u->id)
                                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Sigurado ka bang buburahin ang account na ito?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 rounded-lg font-bold text-xs cursor-pointer" title="Delete User">
                                                        🗑️ Delete
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-[10px] font-bold text-gray-400 px-2 py-1 bg-gray-100 rounded-sm border">
                                                🔒 Protected
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- EDIT USER MODAL CONTAINER -->
        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 border" @click.away="editModal = false">
                <div class="flex items-center justify-between border-b pb-2">
                    <h3 class="text-base font-bold text-gray-800">✏️ Edit Account Details</h3>
                    <button @click="editModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form :action="'{{ url('/admin/users') }}/' + selectedUser.id" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" x-model="selectedUser.name" required class="w-full text-xs p-2.5 border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" x-model="selectedUser.email" required class="w-full text-xs p-2.5 border-gray-300 rounded-md">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Contact Number</label>
                            <input type="text" name="contact_number" x-model="selectedUser.contact_number" class="w-full text-xs p-2.5 border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Purok / Zone</label>
                            <input type="text" name="purok_zone" x-model="selectedUser.purok_zone" class="w-full text-xs p-2.5 border-gray-300 rounded-md">
                        </div>
                    </div>

                    <!-- Role Dropdown -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Account Role</label>
                        <select name="role" x-model="selectedUser.role" class="w-full text-xs p-2.5 border-gray-300 rounded-md">
                            @if(auth()->user()->role === 'developer')
                                <option value="developer">👑 Master Developer</option>
                                <option value="admin">🏛️ Chairman (Admin)</option>
                            @endif
                            <option value="chairman">Chairman</option>
                            <option value="secretary">Secretary</option>
                            <option value="resident">Resident</option>
                        </select>
                    </div>

                    <!-- Delegation Permission Checkbox -->
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg space-y-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" 
                                   name="can_manage_users" 
                                   value="1" 
                                   x-model="selectedUser.can_manage_users" 
                                   class="rounded-sm border-gray-300 text-blue-600">
                            <span class="text-xs font-bold text-gray-800">Delegate Account Management Power</span>
                        </label>
                        <p class="text-[10px] text-gray-500 pl-6">
                            Bigyan ng permiso ang user na ito para ma-view at ma-edit ang accounts list directory.
                        </p>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t">
                        <button type="button" @click="editModal = false" class="px-4 py-2 text-xs font-bold text-gray-600 border rounded-lg hover:bg-gray-100 cursor-pointer">Cancel</button>
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 rounded-lg hover:bg-blue-700 cursor-pointer">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.authenticated>