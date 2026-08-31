<div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

  <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">

      <p class="text-sm text-slate-400">
          Total de atividades
      </p>

      <p class="mt-3 text-3xl font-bold">
          {{-- Total activities --}}
          {{ $activities->total() }}
      </p>

  </div>


  <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">

      <p class="text-sm text-slate-400">
          Usuários ativos
      </p>
      <small class="text-sm text-slate-400">Executaram ações</small>

      <p class="mt-3 text-3xl font-bold text-cyan-400">
          {{-- Count users activities --}}
          {{ $activities->pluck('causer_id')->unique()->count() }}
      </p>

  </div>


  <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">

      <p class="text-sm text-slate-400">
          Último evento
      </p>


      <p class="mt-3 text-lg font-semibold">
          {{-- date --}}
          {{ optional($activities->first())->created_at->diffForHumans() }}
      </p>

  </div>

</div>