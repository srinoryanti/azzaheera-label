@if(session('status') || session('success') || session('error') || $errors->any())
<style>
  .flash-wrap { margin: 14px 0; }
  .flash { padding: 12px 16px; font-size: 13.5px; font-weight: 600; margin-bottom: 10px; border: 1px solid; }
  .flash-info { background: #eef4ff; border-color: #b9c9f0; color: #274690; }
  .flash-ok { background: #f0f9f4; border-color: #9ed8b8; color: #146c43; }
  .flash-err { background: #fdf1f1; border-color: #eab5b5; color: #b02a37; }
  .flash ul { margin: 0; padding-left: 18px; font-weight: 500; }
</style>
<div class="flash-wrap">
  @if(session('status'))<div class="flash flash-info">{{ session('status') }}</div>@endif
  @if(session('success'))<div class="flash flash-ok">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="flash flash-err">{{ session('error') }}</div>@endif
  @if($errors->any())
    <div class="flash flash-err">
      <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif
</div>
@endif
