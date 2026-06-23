@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

  {{-- Özet Kartlar --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach([
      ['label'=>'Today\'s Visitors', 'value'=>$summary['today']['users'],            'icon'=>'👤'],
      ['label'=>'Today\'s Sessions', 'value'=>$summary['today']['sessions'],         'icon'=>'🔗'],
      ['label'=>'30 Days Visitors',  'value'=>$summary['this_month']['users'],       'icon'=>'📅'],
      ['label'=>'30 Days Pageviews','value'=>$summary['this_month']['pageviews'],'icon'=>'📄'],
    ] as $card)
    <div class="bg-white rounded-xl shadow p-5">
      <div class="text-2xl">{{ $card['icon'] }}</div>
      <div class="text-2xl font-bold mt-1">{{ number_format($card['value']) }}</div>
      <div class="text-sm text-gray-500 mt-1">{{ $card['label'] }}</div>
    </div>
    @endforeach
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Ülke Tablosu --}}
    <div class="bg-white rounded-xl shadow p-5">
      <h2 class="font-semibold text-gray-700 mb-4">🌍 Visitors by Country</h2>
      <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-400 border-b">
          <th class="pb-2">Country</th><th class="pb-2 text-right">Visitors</th>
        </tr></thead>
        <tbody>
          @foreach($byCountry as $row)
          <tr class="border-b last:border-0">
            <td class="py-2">{{ $row['country'] }}</td>
            <td class="py-2 text-right font-medium">{{ number_format($row['users']) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Top Pages --}}
    <div class="bg-white rounded-xl shadow p-5">
      <h2 class="font-semibold text-gray-700 mb-4">📄 Top Visited Pages</h2>
      <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-400 border-b">
          <th class="pb-2">Page</th><th class="pb-2 text-right">Pageviews</th>
        </tr></thead>
        <tbody>
          @foreach($topPages as $row)
          <tr class="border-b last:border-0">
            <td class="py-2 truncate max-w-[200px]">{{ $row['page'] }}</td>
            <td class="py-2 text-right font-medium">{{ number_format($row['pageviews']) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  </div>

  {{-- Günlük Grafik (basit bar) --}}
  <div class="bg-white rounded-xl shadow p-5">
    <h2 class="font-semibold text-gray-700 mb-4">📈 Last 30 Days — Daily Visitors</h2>
    <div class="flex items-end gap-0.5 h-32 overflow-x-auto">
      @php $max = !empty($dailyUsers) ? max(array_column($dailyUsers, 'users')) : 1; @endphp
      @foreach($dailyUsers as $d)
        @php $height = round(($d['users'] / $max) * 100); @endphp
        <div class="flex-1 min-w-[6px] bg-indigo-500 rounded-t hover:bg-indigo-700 cursor-default transition-all"
             style="height: {{ $height }}%"
             title="{{ $d['date'] }}: {{ $d['users'] }} visitors">
        </div>
      @endforeach
    </div>
  </div>

</div>
@endsection