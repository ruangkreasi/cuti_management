@extends('layouts.app')

@section('content')
<div x-data="scheduleManager">
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Jadwal Bulanan</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola pembagian shift kerja tim IT Support.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <form action="/schedules" method="GET" class="flex items-center gap-2">
                <select name="month" class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ Carbon\Carbon::parse(sprintf('%04d-%02d-01', $year, $m))->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" class="rounded-xl border-slate-200 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach(range(date('Y')-1, date('Y')+1) as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="p-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 hover:text-indigo-600 hover:border-indigo-200 transition-colors shadow-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
            
            <button @click="showInitialModal = true" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-bold hover:bg-slate-50 shadow-sm transition-all whitespace-nowrap">
                <i class="fa-solid fa-user-tag text-indigo-500"></i> Kelola Inisial
            </button>

            <button id="saveRosterBtn" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all whitespace-nowrap">
                <i class="fa-solid fa-save"></i> Simpan Jadwal
            </button>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="mb-4 p-3 bg-indigo-50 border border-indigo-100 rounded-xl flex items-center gap-3 shadow-sm">
        <div class="bg-white p-2 rounded-lg text-indigo-600 shadow-sm shrink-0">
            <i class="fa-solid fa-info-circle"></i>
        </div>
        <p class="text-xs text-indigo-800 leading-relaxed font-medium">
            <strong>Tips:</strong> Untuk mengisi lebih dari satu orang per shift, cukup ketik inisial lalu klik pilihan yang muncul atau tekan <strong>Enter</strong>.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-4 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500 w-20 sticky left-0 bg-slate-50 z-10 border-r border-slate-200 text-center">Tgl</th>
                        <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">🌅 Pagi</th>
                        <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">☀️ Siang</th>
                        <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">🌙 Malam</th>
                        <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-500">🏢 Middle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @for($d = 1; $d <= $daysInMonth; $d++)
                    @php 
                        $currDate = Carbon\Carbon::parse(sprintf('%04d-%02d-%02d', $year, $month, $d));
                        $isWeekend = $currDate->isWeekend();
                        $dayName = $currDate->translatedFormat('D');
                    @endphp
                    <tr class="{{ $isWeekend ? 'bg-rose-50/30' : 'hover:bg-slate-50/50' }} transition-colors">
                        <td class="px-4 py-3 sticky left-0 bg-white z-10 border-r border-slate-200 text-center shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)] {{ $isWeekend ? 'bg-rose-50' : 'bg-white' }}">
                            <div class="text-xs font-bold {{ $isWeekend ? 'text-rose-600' : 'text-slate-700' }}">{{ $d }}</div>
                            <div class="text-[10px] text-slate-400 uppercase tracking-tighter">{{ $dayName }}</div>
                        </td>
                        
                        @foreach(['P', 'S', 'M', 'Mid'] as $shift)
                        <td class="px-3 py-2 align-top">
                            <div class="shift-cell" data-day="{{ $d }}" data-shift="{{ $shift }}">
                                <div class="flex flex-wrap gap-1.5 mb-1.5 roster-tags" id="tags-{{ $d }}-{{ $shift }}">
                                    @foreach($roster[$d][$shift] as $per)
                                    <span class="group inline-flex items-center gap-1 px-2 py-1 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 shadow-sm hover:border-indigo-300 transition-all cursor-default" data-id="{{ $per['id'] }}">
                                       <span class="text-indigo-600 font-bold border-r border-slate-100 pr-1 mr-0.5">{{ $per['initial'] }}</span>
                                       {{ $per['name'] }}
                                       <button onclick="removeStaffFromRoster(this)" class="ml-1 text-slate-300 hover:text-rose-500 transition-colors"><i class="fa-solid fa-circle-xmark"></i></button>
                                    </span>
                                    @endforeach
                                </div>
                                <div class="relative">
                                    <input type="text" 
                                           class="roster-input w-full bg-slate-50 border-0 rounded-lg px-2.5 py-1.5 text-xs placeholder:text-slate-300 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition-all italic" 
                                           placeholder="Ketik inisial..." 
                                           autocomplete="off"
                                           data-day="{{ $d }}"
                                           data-shift="{{ $shift }}">
                                    <div class="roster-autocomplete hidden absolute left-0 top-full z-[100] w-full max-w-[200px] mt-1 bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden"></div>
                                </div>
                            </div>
                        </td>
                        @endforeach
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL KELOLA INISIAL STAFF -->
    <div x-show="showInitialModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         style="display: none;">
        
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl border border-slate-200 overflow-hidden flex flex-col max-h-[80vh]"
             @click.away="showInitialModal = false">
            <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center text-white shrink-0">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-user-tag text-indigo-200"></i>
                    <h3 class="font-bold text-lg">Kelola Inisial Staff</h3>
                </div>
                <button @click="showInitialModal = false" class="text-indigo-200 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto">
                <p class="text-[13px] text-slate-500 mb-6 bg-slate-50 p-3 rounded-xl border border-dashed border-slate-200">
                    Atur inisial unik untuk setiap staff untuk memudahkan pengisian jadwal.
                </p>
                
                <div class="space-y-3">
                    <template x-for="(staff, index) in staffData" :key="staff.id">
                        <div class="flex items-center justify-between p-3 rounded-xl transition-colors hover:bg-slate-50 even:bg-slate-50/50">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-700 text-sm" x-text="staff.name"></span>
                                <span class="text-[10px] text-slate-400 font-mono tracking-wider">USER ID: <span x-text="staff.id.substring(0,8)"></span></span>
                            </div>
                            <input type="text" 
                                   x-model="staff.initial"
                                   placeholder="..."
                                   maxlength="5"
                                   class="w-20 bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-center font-bold text-indigo-600 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 uppercase">
                        </div>
                    </template>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shrink-0">
                <button @click="showInitialModal = false" class="px-4 py-2 text-sm font-bold text-slate-600 hover:text-slate-800 transition-colors">Batal</button>
                <button @click="saveInitials()" id="saveInitialsBtn" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<template id="staffTagTemplate">
    <span class="group inline-flex items-center gap-1 px-2 py-1 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 shadow-sm hover:border-indigo-300 transition-all cursor-default" data-id="">
        <span class="initial-label text-indigo-600 font-bold border-r border-slate-100 pr-1 mr-0.5"></span>
        <span class="name-label"></span>
        <button onclick="removeStaffFromRoster(this)" class="ml-1 text-slate-300 hover:text-rose-500 transition-colors"><i class="fa-solid fa-circle-xmark"></i></button>
    </span>
</template>

@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('scheduleManager', () => ({
            showInitialModal: false,
            staffData: @json($staff->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'initial' => $s->initial_code])),
            
            async saveInitials() {
                const btn = document.getElementById('saveInitialsBtn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan...';
                btn.disabled = true;

                const initials = {};
                this.staffData.forEach(s => {
                    initials[s.id] = s.initial;
                });

                try {
                    const res = await fetch('/schedules/initials', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ initials })
                    });
                    const data = await res.json();
                    if (data.success) {
                        window.location.href = `/schedules?month={{ $month }}&year={{ $year }}`;
                    } else {
                        throw new Error(data.message || 'Gagal menyimpan inisial');
                    }
                } catch (err) {
                    alert(err.message || 'Gagal menyimpan inisial');
                    console.error(err);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            }
        }));
    });

    document.querySelectorAll('.roster-input').forEach(input => {
        input.addEventListener('input', function() {
            const query = this.value.toUpperCase();
            const resultsBox = this.nextElementSibling;
            
            if (!query) {
                resultsBox.classList.add('hidden');
                return;
            }
            
            // Get data from Alpine
            const alpineComponent = Alpine.$data(this.closest('[x-data]'));
            const staffMapping = alpineComponent ? alpineComponent.staffData : [];
            
            const matches = staffMapping.filter(s => 
                (s.initial && s.initial.startsWith(query)) || 
                s.name.toUpperCase().includes(query)
            );
            
            if (matches.length > 0) {
                resultsBox.innerHTML = matches.map(s => `
                    <div class="px-3 py-2 hover:bg-slate-50 cursor-pointer border-b border-slate-50 last:border-0 flex items-center justify-between" 
                         onclick="selectStaffForRoster('${this.dataset.day}', '${this.dataset.shift}', '${s.id}', '${s.name}', '${s.initial}')">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider">${s.initial || '-'}</span>
                            <span class="text-xs font-semibold text-slate-700">${s.name}</span>
                        </div>
                        <i class="fa-solid fa-plus text-slate-300 text-[10px]"></i>
                    </div>
                `).join('');
                resultsBox.classList.remove('hidden');
            } else {
                resultsBox.classList.add('hidden');
            }
        });

        // Close autocomplete on blur
        input.addEventListener('blur', function() {
            setTimeout(() => {
                this.nextElementSibling.classList.add('hidden');
            }, 200);
        });

        // Handle Enter key
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const resultsBox = this.nextElementSibling;
                const firstResult = resultsBox.querySelector('.cursor-pointer');
                if (firstResult) {
                    firstResult.click();
                    this.value = '';
                }
            }
        });
    });

    function selectStaffForRoster(day, shift, id, name, initial) {
        const container = document.getElementById(`tags-${day}-${shift}`);
        if (container.querySelector(`[data-id="${id}"]`)) {
            const input = container.parentElement.querySelector('input');
            input.value = '';
            input.focus();
            return;
        }
        const template = document.getElementById('staffTagTemplate');
        const clone = template.content.cloneNode(true);
        const tag = clone.querySelector('span');
        tag.dataset.id = id;
        tag.querySelector('.initial-label').textContent = initial;
        tag.querySelector('.name-label').textContent = name;
        container.appendChild(clone);
        const input = container.parentElement.querySelector('input');
        input.value = '';
        input.focus();
    }

    function removeStaffFromRoster(btn) {
        btn.parentElement.remove();
    }

    document.getElementById('saveRosterBtn').addEventListener('click', function() {
        const btn = this;
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan...';
        btn.disabled = true;

        const rosterData = {};
        document.querySelectorAll('.shift-cell').forEach(cell => {
            const day = cell.dataset.day;
            const shift = cell.dataset.shift;
            if (!rosterData[day]) rosterData[day] = {};
            const ids = Array.from(cell.querySelectorAll('.roster-tags span[data-id]')).map(tag => tag.dataset.id);
            rosterData[day][shift] = ids;
        });

        fetch('/schedules/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                year: '{{ $year }}',
                month: '{{ $month }}',
                days: rosterData
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = `/schedules?month={{ $month }}&year={{ $year }}`;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal menyimpan jadwal. Silakan coba lagi.');
            btn.innerHTML = originalContent;
            btn.disabled = false;
        });
    });
</script>
@endpush
