@extends('layout')

@section('content')
<div class="mx-auto max-w-7xl">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight">
            Activity Logs
        </h1>

        <p class="mt-2 text-slate-400">
            Histórico de ações realizadas no sistema
        </p>
    </div>

   <x-actions />

        {{-- Cards --}}
    <x-cards :activities="$activities"/>

        {{-- Tabela --}}
    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 px-6 py-5">

            <h2 class="font-semibold text-lg">
                Últimas atividades
            </h2>

        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
              <thead class="bg-slate-800/50 text-xs uppercase text-slate-400">

                  <tr>
                      <th class="px-6 py-4">
                          Usuário
                      </th>

                      <th class="px-6 py-4">
                          Evento
                      </th>

                      <th class="px-6 py-4">
                          Descrição
                      </th>

                      <th class="px-6 py-4">
                          Registro
                      </th>

                      <th class="px-6 py-4">
                          Data
                      </th>

                      <th class="px-6 py-4"></th>

                  </tr>
              </thead>

              <tbody class="divide-y divide-slate-800">

                    @forelse($activities as $activity)

                        <tr class="transition hover:bg-slate-800/40">

                            {{-- Usuário --}}
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 font-bold text-white">

                                        {{ strtoupper(substr($activity->causer?->name ?? 'S',0,1)) }}

                                    </div>

                                    <div>

                                        <p class="font-medium text-white">
                                            {{ $activity->causer?->name ?? 'Sistema' }}
                                        </p>

                                        <p class="text-sm text-slate-400">
                                            {{ $activity->causer?->email ?? '-' }}
                                        </p>


                                    </div>

                                </div>

                            </td>

                            {{-- Evento --}}
                            <td class="px-6 py-5">
                                @php
                                    $badge = match($activity->event) {

                                        'created' =>
                                        'bg-emerald-500/20 text-emerald-400',

                                        'updated' =>
                                        'bg-blue-500/20 text-blue-400',

                                        'deleted' =>
                                        'bg-red-500/20 text-red-400',

                                        default =>
                                        'bg-slate-700 text-slate-300'

                                    };
                                @endphp

                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">

                                    {{ strtoupper($activity->event ?? 'ACTION') }}

                                </span>

                            </td>

                            {{-- Descrição --}}
                            <td class="px-6 py-5">

                                <p class="font-medium text-white">
                                    {{ $activity->description }}
                                </p>
                                <small>

                                   @if (in_array($activity->event,['updated','deleted']))
                                  {{data_get($activity->attribute_changes, 'old.name')}}
                                  ->
                                  {{ data_get($activity->attribute_changes, 'attributes.name') ?? 'deletado' }}
                                  @endif
                                </small>


                                @if($activity->properties?->count())

                                    <p class="mt-1 text-sm text-slate-400">

                                        {{ $activity->properties->count() }}
                                        propriedades

                                    </p>

                                @endif
                            </td>

                            {{-- Subject --}}
                            <td class="px-6 py-5">

                                @if($activity->subject)

                                    <p class="font-medium text-white">
                                        {{ class_basename($activity->subject_type) }}
                                    </p>

                                    <p class="text-sm text-slate-400">
                                        #{{ $activity->subject_id }}
                                    </p>
                                @else
                                    <span class="text-slate-500">
                                        -
                                    </span>
                                @endif
                            </td>

                            {{-- Data --}}
                            <td class="px-6 py-5 text-sm text-slate-400">

                                <p>
                                    {{ $activity->created_at->format('d/m/Y H:i') }}
                                </p>

                                <p class="mt-1">
                                    {{ $activity->created_at->diffForHumans() }}
                                </p>

                            </td>

                            <td class="px-6 py-5">
                              @if ($activity->event !== 'deleted')
                                <form action="" method="post">
                                  @csrf
                                  @method('DELETE')
                                  <button class="bg-red-500 text-white text-xs rounded p-2 cursor-pointer">Deletar</button>
                              </form>
                              @endif

                            </td>

                        </tr>

                    @empty
                        <tr>

                            <td colspan="5"
                                class="px-6 py-12 text-center text-slate-400">
                                Nenhuma atividade encontrada.
                            </td>

                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Paginação --}}
        <div class="mt-6">
            {{ $activities->links() }}
        </div>

    </div>

@endsection