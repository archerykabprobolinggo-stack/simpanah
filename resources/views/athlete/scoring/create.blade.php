@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 pb-12" x-data="archeryScoring()">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Input Skoring Baru (6x6) 🎯</h1>
            <p class="text-xs text-slate-500">Masukkan nilai per panah (Total 72 Panah / Max 720 Point).</p>
        </div>
        <a href="{{ route('athlete.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700">← Kembali</a>
    </div>

    <form action="{{ route('athlete.scoring.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Input Hidden untuk dikirim ke Backend Controller -->
        <input type="hidden" name="session_1_data" :value="JSON.stringify(session1)">
        <input type="hidden" name="session_2_data" :value="JSON.stringify(session2)">
        <input type="hidden" name="session_1_score" :value="totalSession(session1)">
        <input type="hidden" name="session_2_score" :value="totalSession(session2)">
        <input type="hidden" name="total_x" :value="countValue('X')">
        <input type="hidden" name="total_ten" :value="countValue('10')">

        <!-- Header Parameter Sesi -->
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Sesi</label>
                <select name="session_type" class="w-full text-xs font-medium border-slate-200 rounded-xl focus:ring-arkab-purple focus:border-arkab-purple">
                    <option value="Latihan Rutin">Latihan Rutin</option>
                    <option value="Kejuaraan">Kejuaraan</option>
                    <option value="Simulasi">Simulasi Match</option>
                </select>
            </div>

            <div>
                <label for="distance" class="block text-xs font-bold text-slate-600 mb-1">
                    Jarak Tembak (Meter)
                </label>
                <select name="distance" id="distance" class="w-full text-xs font-semibold rounded-xl border-slate-200 focus:border-arkab-purple focus:ring-arkab-purple">
                    <option value="10" {{ old('distance') == '10' ? 'selected' : '' }}>10 Meter</option>
                    <option value="15" {{ old('distance') == '15' ? 'selected' : '' }}>15 Meter</option>
                    <option value="20" {{ old('distance') == '20' ? 'selected' : '' }}>20 Meter</option>
                    <option value="25" {{ old('distance') == '25' ? 'selected' : '' }}>25 Meter</option>
                    <option value="30" {{ old('distance', '30') == '30' ? 'selected' : '' }}>30 Meter</option>
                    <option value="40" {{ old('distance') == '40' ? 'selected' : '' }}>40 Meter</option>
                    <option value="50" {{ old('distance') == '50' ? 'selected' : '' }}>50 Meter</option>
                    <option value="60" {{ old('distance') == '60' ? 'selected' : '' }}>60 Meter</option>
                    <option value="70" {{ old('distance') == '70' ? 'selected' : '' }}>70 Meter</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Tipe Target Face</label>
                <select name="target_face" class="w-full text-xs font-medium border-slate-200 rounded-xl focus:ring-arkab-purple focus:border-arkab-purple">
                    <option value="Full Ring (1-10)">Full Ring (1-10)</option>
                    <option value="Six Ring (6-10)">Six Ring (6-10)</option>
                </select>
            </div>
        </div>

        <!-- Tab Navigasi Sesi 1 & Sesi 2 -->
        <div class="flex items-center justify-between bg-slate-100 p-1.5 rounded-2xl w-fit gap-2">
            <button type="button" @click="currentSession = 1"
                :class="currentSession === 1 ? 'bg-arkab-purple text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                class="px-5 py-2 text-xs font-bold rounded-xl transition">
                Sesi 1 (<span x-text="totalSession(session1)"></span>)
            </button>
            <button type="button" @click="currentSession = 2"
                :class="currentSession === 2 ? 'bg-arkab-purple text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                class="px-5 py-2 text-xs font-bold rounded-xl transition">
                Sesi 2 (<span x-text="totalSession(session2)"></span>)
            </button>
        </div>

        <!-- MAIN SCORING CARD -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800">
                        LEMBAR NILAI <span x-text="'SESI ' + currentSession"></span>
                    </h2>
                    <p class="text-xs text-slate-400">Pilih rambu dan gunakan keypad skor di bawah untuk memasukkan nilai 6 anak panah.</p>
                </div>
                <div class="flex gap-4 text-xs font-bold">
                    <div class="bg-purple-50 text-arkab-purple px-4 py-2 rounded-2xl border border-purple-100">
                        Total Sesi: <span class="text-sm font-black" x-text="currentSession === 1 ? totalSession(session1) : totalSession(session2)"></span> / 360
                    </div>
                    <div class="bg-amber-50 text-amber-700 px-4 py-2 rounded-2xl border border-amber-100">
                        Total Akumulasi: <span class="text-sm font-black" x-text="totalSession(session1) + totalSession(session2)"></span> / 720
                    </div>
                </div>
            </div>

            <!-- TABEL LEMBAR RAMBU (6 RAMBU) -->
            <div class="overflow-x-auto">
                <table class="w-full text-center text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                            <th class="py-3 px-2 w-16">Rambu</th>
                            <th class="py-3 px-2" colspan="6">Anak Panah (1 - 6)</th>
                            <th class="py-3 px-2 w-20">Total</th>
                            <th class="py-3 px-2 w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        <template x-for="(end, index) in getCurrentSessionData()" :key="index">
                            <tr :class="activeEnd === index ? 'bg-purple-50/50' : ''" class="hover:bg-slate-50 transition cursor-pointer" @click="activeEnd = index">
                                <td class="py-3 font-bold text-slate-700">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full" :class="activeEnd === index ? 'bg-arkab-purple text-white' : 'bg-slate-100 text-slate-600'" x-text="index + 1"></span>
                                </td>

                                <template x-for="(arrow, aIdx) in end" :key="aIdx">
                                    <td class="py-2 px-1">
                                        <div class="w-9 h-9 rounded-xl border flex items-center justify-center font-black text-xs mx-auto transition"
                                            :class="getBadgeColor(arrow)">
                                            <span x-text="arrow || '-'"></span>
                                        </div>
                                    </td>
                                </template>

                                <td class="py-3 font-black text-slate-800 text-sm" x-text="calculateEndTotal(end)"></td>

                                <td class="py-3">
                                    <button type="button" @click.stop="clearEnd(index)" class="text-[10px] text-red-500 hover:text-red-700 font-bold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-lg transition">
                                        Reset
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- KEYPAD DIGITAL SCORING -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">
                        Input Rambu Ke-<span class="text-arkab-purple text-sm" x-text="activeEnd + 1"></span> (Panah Ke-<span x-text="getArrowIndex() + 1"></span>)
                    </span>
                    <button type="button" @click="backspace()" class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center gap-1 bg-white px-3 py-1.5 rounded-xl border shadow-sm">
                        ⌫ Hapus Terakhir
                    </button>
                </div>

                <div class="grid grid-cols-6 sm:grid-cols-12 gap-2">
                    <button type="button" @click="addScore('X')" class="py-3 bg-amber-400 hover:bg-amber-300 text-slate-900 font-black rounded-xl text-sm shadow-sm transition">X</button>
                    <button type="button" @click="addScore('10')" class="py-3 bg-amber-400 hover:bg-amber-300 text-slate-900 font-black rounded-xl text-sm shadow-sm transition">10</button>
                    <button type="button" @click="addScore('9')" class="py-3 bg-amber-300 hover:bg-amber-200 text-slate-900 font-black rounded-xl text-sm shadow-sm transition">9</button>
                    <button type="button" @click="addScore('8')" class="py-3 bg-red-500 hover:bg-red-400 text-white font-black rounded-xl text-sm shadow-sm transition">8</button>
                    <button type="button" @click="addScore('7')" class="py-3 bg-red-500 hover:bg-red-400 text-white font-black rounded-xl text-sm shadow-sm transition">7</button>
                    <button type="button" @click="addScore('6')" class="py-3 bg-blue-500 hover:bg-blue-400 text-white font-black rounded-xl text-sm shadow-sm transition">6</button>
                    <button type="button" @click="addScore('5')" class="py-3 bg-blue-500 hover:bg-blue-400 text-white font-black rounded-xl text-sm shadow-sm transition">5</button>
                    <button type="button" @click="addScore('4')" class="py-3 bg-slate-800 hover:bg-slate-700 text-white font-black rounded-xl text-sm shadow-sm transition">4</button>
                    <button type="button" @click="addScore('3')" class="py-3 bg-slate-800 hover:bg-slate-700 text-white font-black rounded-xl text-sm shadow-sm transition">3</button>
                    <button type="button" @click="addScore('2')" class="py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-black rounded-xl text-sm shadow-sm transition">2</button>
                    <button type="button" @click="addScore('1')" class="py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-black rounded-xl text-sm shadow-sm transition">1</button>
                    <button type="button" @click="addScore('M')" class="py-3 bg-slate-400 hover:bg-slate-500 text-white font-black rounded-xl text-sm shadow-sm transition">M</button>
                </div>
            </div>

            <!-- NAVIGASI KONTROL TOMBOL -->
            <div class="flex items-center justify-between pt-2">
                <button type="button" x-show="currentSession === 2" @click="currentSession = 1" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-2xl transition">
                    ← Sesi 1
                </button>
                <div class="ml-auto flex gap-3">
                    <button type="button" x-show="currentSession === 1" @click="currentSession = 2; activeEnd = 0;" class="px-6 py-3 bg-arkab-purple hover:bg-purple-800 text-white font-bold text-xs rounded-2xl shadow-md transition">
                        Lanjut ke Sesi 2 →
                    </button>
                    <button type="submit" x-show="currentSession === 2" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-2xl shadow-lg transition">
                        ✓ Simpan Total Skoring (720)
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function archeryScoring() {
    return {
        currentSession: 1,
        activeEnd: 0,
        session1: Array.from({ length: 6 }, () => ['', '', '', '', '', '']),
        session2: Array.from({ length: 6 }, () => ['', '', '', '', '', '']),

        getCurrentSessionData() {
            return this.currentSession === 1 ? this.session1 : this.session2;
        },

        getArrowIndex() {
            const currentEnd = this.getCurrentSessionData()[this.activeEnd];
            const emptyIdx = currentEnd.findIndex(val => val === '');
            return emptyIdx === -1 ? 5 : emptyIdx;
        },

        addScore(val) {
            const data = this.getCurrentSessionData();
            const currentEnd = data[this.activeEnd];
            const emptyIdx = currentEnd.findIndex(v => v === '');

            if (emptyIdx !== -1) {
                currentEnd[emptyIdx] = val;
                if (emptyIdx === 5 && this.activeEnd < 5) {
                    this.activeEnd++;
                }
            }
        },

        backspace() {
            const data = this.getCurrentSessionData();
            const currentEnd = data[this.activeEnd];
            let lastFilledIdx = -1;

            for (let i = 5; i >= 0; i--) {
                if (currentEnd[i] !== '') {
                    lastFilledIdx = i;
                    break;
                }
            }

            if (lastFilledIdx !== -1) {
                currentEnd[lastFilledIdx] = '';
            } else if (this.activeEnd > 0) {
                this.activeEnd--;
                const prevEnd = data[this.activeEnd];
                for (let i = 5; i >= 0; i--) {
                    if (prevEnd[i] !== '') {
                        prevEnd[i] = '';
                        break;
                    }
                }
            }
        },

        clearEnd(index) {
            const data = this.getCurrentSessionData();
            data[index] = ['', '', '', '', '', ''];
            this.activeEnd = index;
        },

        calculateEndTotal(end) {
            return end.reduce((sum, val) => {
                if (val === 'X' || val === '10') return sum + 10;
                if (val === 'M' || val === '') return sum + 0;
                return sum + (parseInt(val) || 0);
            }, 0);
        },

        totalSession(sessionData) {
            return sessionData.reduce((total, end) => total + this.calculateEndTotal(end), 0);
        },

        countValue(targetVal) {
            let count = 0;
            const allData = [...this.session1, ...this.session2];
            allData.forEach(end => {
                end.forEach(val => {
                    if (val === targetVal) count++;
                });
            });
            return count;
        },

        getBadgeColor(val) {
            if (val === 'X' || val === '10' || val === '9') return 'bg-amber-100 text-amber-900 border-amber-300';
            if (val === '8' || val === '7') return 'bg-red-100 text-red-900 border-red-300';
            if (val === '6' || val === '5') return 'bg-blue-100 text-blue-900 border-blue-300';
            if (val === '4' || val === '3') return 'bg-slate-800 text-white border-slate-900';
            if (val === '2' || val === '1') return 'bg-slate-100 text-slate-800 border-slate-300';
            if (val === 'M') return 'bg-slate-300 text-slate-700 border-slate-400';
            return 'bg-slate-50 text-slate-300 border-slate-200';
        }
    }
}
</script>
@endsection