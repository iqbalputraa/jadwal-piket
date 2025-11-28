@extends('layouts.app')

@section('title', 'Manage Class')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white shadow-md rounded-lg overflow-hidden p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold">Daftar Siswa {{ $class->name }}</h2>
                    <a href="{{ route('admin.students.create', ['school_class_id' => $class->id]) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Tambah Siswa</a>
                </div>

                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Induk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($students as $student)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->student_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.students.edit', ['student' => $student, 'redirect_class_id' => $class->id]) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                    <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_class_id" value="{{ $class->id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Hapus siswa ini dari kelas?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white shadow-md rounded-lg overflow-hidden p-6">
                <h3 class="text-xl font-semibold mb-4">Jadwal Kelas</h3>
                @php
                    $dayLabels = [
                        'Monday' => 'Senin',
                        'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday' => 'Kamis',
                        'Friday' => 'Jumat',
                    ];
                @endphp

                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday'] as $d)
                    @php $label = $dayLabels[$d] ?? $d; @endphp
                    <div class="mb-3">
                        <div class="flex justify-between items-center">
                            <h4 class="font-medium">{{ $label }}</h4>
                            <button type="button" class="text-sm text-white bg-green-500 hover:bg-green-600 px-3 py-1 rounded manage-toggle" data-day="{{ $d }}">Atur</button>
                        </div>

                        {{-- current assigned --}}
                        <ul class="text-sm text-gray-700 mb-2">
                            @foreach($current[$d] ?? [] as $item)
                                <li class="flex start items-center py-1">
                                    <span class="space-x-2">
                                        {{ $item->student->student_number }}
                                    </span>
                                    <span class="mx-6">{{ $item->student->name }}</span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- manage panel (hidden by default) --}}
                        <div class="manage-panel hidden bg-white border border-gray-100 p-4 rounded-md shadow-sm" id="manage-{{ $d }}">
                            @if($students->isEmpty())
                                <p class="text-sm text-gray-500">Kelas ini belum memiliki siswa.</p>
                            @else
                                <form action="{{ route('admin.classes.assignSchedules', $class) }}" method="POST" class="assign-form" data-day="{{ $d }}">
                                    @csrf
                                    <input type="hidden" name="_day" value="{{ $d }}">
                                    <div class="mb-2">
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" class="select-all" data-day="{{ $d }}"> <span class="ml-2 text-sm">Pilih semua</span>
                                        </label>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                                        @foreach($students as $s)
                                            @php $isChecked = in_array($s->id, $scheduled[$d] ?? []); @endphp
                                            <label class="inline-flex items-center p-2 rounded hover:bg-gray-50">
                                                <input type="checkbox" name="assignments[{{ $d }}][]" value="{{ $s->id }}" class="assign-checkbox assign-{{ $d }}" {{ $isChecked ? 'checked' : '' }}>
                                                <span class="ml-2">{{ $s->name }} <span class="text-xs text-gray-400">({{ $s->student_number }})</span></span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="flex justify-end space-x-2 mt-3">
                                        <button type="button" class="manage-cancel bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300" data-day="{{ $d }}">Batal</button>
                                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Tugaskan ke {{ $label }}</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        // mapping English->Indonesian labels for confirmation messages
                        var dayLabels = @json($dayLabels);

                        // toggle manage panels and update select-all state
                        document.querySelectorAll('.manage-toggle').forEach(function(btn){
                            btn.addEventListener('click', function(){
                                var day = btn.getAttribute('data-day');
                                var panel = document.getElementById('manage-' + day);
                                if (!panel) return;
                                panel.classList.toggle('hidden');

                                // when showing panel, set select-all based on checkbox states
                                if (!panel.classList.contains('hidden')) {
                                    var checks = panel.querySelectorAll('.assign-' + day);
                                    var allChecked = checks.length > 0 && Array.from(checks).every(function(c){ return c.checked; });
                                    var selectAll = panel.querySelector('.select-all[data-day="' + day + '"]');
                                    if (selectAll) selectAll.checked = allChecked;
                                }
                            });
                        });

                        // select-all behavior per day
                        document.querySelectorAll('.select-all').forEach(function(cb){
                            cb.addEventListener('change', function(){
                                var day = cb.getAttribute('data-day');
                                var checks = document.querySelectorAll('.assign-' + day);
                                checks.forEach(function(c){ c.checked = cb.checked; });
                            });
                        });

                        // cancel/hide manage panel per day
                        document.querySelectorAll('.manage-cancel').forEach(function(btn){
                            btn.addEventListener('click', function(){
                                var day = btn.getAttribute('data-day');
                                var panel = document.getElementById('manage-' + day);
                                if (panel) panel.classList.add('hidden');
                            });
                        });
                        // confirmation on submit: ensure at least one selected and show nice modal
                        var modal = document.getElementById('confirm-modal');
                        var modalMessage = document.getElementById('confirm-modal-message');
                        var modalConfirmBtn = document.getElementById('confirm-modal-confirm');
                        var modalCancelBtn = document.getElementById('confirm-modal-cancel');

                        document.querySelectorAll('.assign-form').forEach(function(form){
                            form.addEventListener('submit', function(e){
                                e.preventDefault();
                                var day = form.getAttribute('data-day');
                                var checks = form.querySelectorAll('.assign-' + day + ':checked');
                                var count = checks.length;
                                var label = dayLabels[day] || day;
                                // show modal (support 0 = remove all schedules for this day)
                                if (count === 0) {
                                    modalMessage.textContent = 'Hapus semua jadwal pada ' + label + '?';
                                } else {
                                    modalMessage.textContent = 'Tugaskan ' + count + ' siswa pada ' + label + '?';
                                }
                                modal.classList.remove('hidden');

                                var confirmed = false;
                                // adjust confirm button text depending on action
                                if (count === 0) {
                                    modalConfirmBtn.textContent = 'Ya, Hapus';
                                } else {
                                    modalConfirmBtn.textContent = 'Ya, Tugaskan';
                                }

                                function onConfirm(){
                                    confirmed = true;
                                    modal.classList.add('hidden');
                                    modalConfirmBtn.removeEventListener('click', onConfirm);
                                    modalCancelBtn.removeEventListener('click', onCancel);
                                    form.submit();
                                }
                                function onCancel(){
                                    modal.classList.add('hidden');
                                    modalConfirmBtn.removeEventListener('click', onConfirm);
                                    modalCancelBtn.removeEventListener('click', onCancel);
                                }

                                modalConfirmBtn.addEventListener('click', onConfirm);
                                modalCancelBtn.addEventListener('click', onCancel);

                                return false;
                            });
                        });
                    });
                </script>

                <!-- Confirmation Modal -->
                <div id="confirm-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
                    <div class="bg-white rounded-lg shadow-lg max-w-md w-full">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold mb-2">Konfirmasi</h3>
                            <p id="confirm-modal-message" class="mb-4"></p>
                            <div class="flex justify-end space-x-2">
                                <button id="confirm-modal-cancel" class="px-4 py-2 rounded bg-gray-200">Batal</button>
                                <button id="confirm-modal-confirm" class="px-4 py-2 rounded bg-green-500 text-white">Ya, Tugaskan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
