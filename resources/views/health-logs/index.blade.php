@extends('layouts.app')

@section('title', 'Sağlık Kayıtları')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('pregnancies.show', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Hamileliğe Dön
        </a>
        <a href="{{ route('pregnancies.health-logs.create', $pregnancy) }}" class="btn-primary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Kayıt Ekle
        </a>
    </div>

    <h1 class="font-display text-3xl font-semibold text-gray-800 mb-6">Sağlık Kayıtları</h1>

    {{-- Kilo ve Tansiyon Grafikleri --}}
    @if($healthLogs->isNotEmpty() && (collect($chartData['weight'])->filter()->isNotEmpty() || collect($chartData['systolic'])->filter()->isNotEmpty()))
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        @if(collect($chartData['weight'])->filter()->isNotEmpty())
        <div class="card p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Kilo Trendi (Son 90 Gün)</h3>
            <div class="h-64">
                <canvas id="weightChart"></canvas>
            </div>
        </div>
        @endif
        @if(collect($chartData['systolic'])->filter()->isNotEmpty())
        <div class="card p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Tansiyon Trendi (Son 90 Gün)</h3>
            <div class="h-64">
                <canvas id="bloodPressureChart"></canvas>
            </div>
        </div>
        @endif
    </div>
    @endif

    @if($healthLogs->isEmpty())
    <div class="card p-12 text-center">
        <p class="text-gray-500 mb-4">Henüz sağlık kaydı eklenmemiş.</p>
        <a href="{{ route('pregnancies.health-logs.create', $pregnancy) }}" class="btn-primary inline-block">İlk Kaydı Ekleyin</a>
    </div>
    @else
    {{-- Mobil: Kart görünümü --}}
    <div class="md:hidden space-y-4">
        @foreach($healthLogs as $log)
        <div class="card p-4">
            <div class="flex justify-between items-start mb-2">
                <span class="font-medium text-gray-800">{{ $log->log_date->translatedFormat('d M Y') }}</span>
                <div class="flex gap-3">
                    <a href="{{ route('pregnancies.health-logs.edit', [$pregnancy, $log]) }}" class="text-rose-600 text-sm font-medium">Düzenle</a>
                    <form action="{{ route('pregnancies.health-logs.destroy', [$pregnancy, $log]) }}" method="POST" class="inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm">Sil</button>
                    </form>
                </div>
            </div>
            <div class="flex gap-4 text-sm text-gray-600">
                <span>{{ $log->weight ? $log->weight . ' kg' : '-' }} kilo</span>
                <span>@if($log->blood_pressure_systolic){{ $log->blood_pressure_systolic }}/{{ $log->blood_pressure_diastolic }} @else - @endif tansiyon</span>
                <span>{{ $log->kick_count ?? '-' }} tepe</span>
            </div>
        </div>
        @endforeach
    </div>
    {{-- Masaüstü: Tablo --}}
    <div class="hidden md:block card overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tarih</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Kilo</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tansiyon</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tepe Hareketleri</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($healthLogs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $log->log_date->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $log->weight ? $log->weight . ' kg' : '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">
                        @if($log->blood_pressure_systolic)
                            {{ $log->blood_pressure_systolic }}/{{ $log->blood_pressure_diastolic }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $log->kick_count ?? '-' }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('pregnancies.health-logs.edit', [$pregnancy, $log]) }}" class="text-rose-600 hover:text-rose-700 text-sm font-medium">Düzenle</a>
                        <form action="{{ route('pregnancies.health-logs.destroy', [$pregnancy, $log]) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $healthLogs->links() }}</div>
    @endif
</div>

@if($healthLogs->isNotEmpty())
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = @json($chartData);
    const weightData = chartData.weight.filter(w => w != null);
    const systolicData = chartData.systolic.filter(s => s != null);
    const labels = chartData.labels;

    if (weightData.length > 0) {
        const ctx1 = document.getElementById('weightChart');
        if (ctx1) {
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Kilo (kg)',
                        data: chartData.weight,
                        borderColor: '#e8a4b8',
                        backgroundColor: 'rgba(232, 164, 184, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: false }
                    }
                }
            });
        }
    }

    if (systolicData.length > 0) {
        const ctx2 = document.getElementById('bloodPressureChart');
        if (ctx2) {
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Büyük', data: chartData.systolic, borderColor: '#9dd9d2', fill: false, tension: 0.3 },
                        { label: 'Küçük', data: chartData.diastolic, borderColor: '#ffb5a7', fill: false, tension: 0.3 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        y: { beginAtZero: false }
                    }
                }
            });
        }
    }
});
</script>
@endpush
@endif
@endsection
