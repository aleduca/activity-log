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
    <x-cards />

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

                  {{-- Aqui vou colocar $activities --}}
                  @forelse([] as $activity)

                      <tr class="transition hover:bg-slate-800/40">

                          {{-- Usuário --}}
                          <td class="px-6 py-5">

                              <div class="flex items-center gap-3">

                                  <div
                                      class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 font-bold text-white">

                                      {{-- Causer first letter --}}
                                  </div>

                                  <div>

                                      <p class="font-medium text-white">
                                          {{-- Causer name --}}
                                      </p>

                                      <p class="text-sm text-slate-400">
                                          {{-- Causer e-mail --}}
                                      </p>

                                  </div>

                              </div>

                          </td>

                          {{-- Evento --}}
                          <td class="px-6 py-5">
                              {{-- Badge de activities --}}
                          </td>

                          {{-- Descrição --}}
                          <td class="px-6 py-5">

                              <p class="font-medium text-white">
                                  {{-- Activity Description --}}
                              </p>
                              <small>
                                {{-- Attributes changed --}}
                              </small>

                              {{-- If properties count --}}
                          </td>

                          {{-- Subject --}}
                          <td class="px-6 py-5">
                              {{-- If actibity subject --}}
                          </td>

                          {{-- Data --}}
                          <td class="px-6 py-5 text-sm text-slate-400">

                              <p>
                                  {{-- Activity date --}}
                              </p>

                              <p class="mt-1">
                                  {{-- Activity date diffForHumans --}}
                              </p>

                          </td>

                          <td class="px-6 py-5">
                            {{-- If event is delete do not show button --}}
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
          {{-- Paginate links --}}
      </div>

  </div>

@endsection