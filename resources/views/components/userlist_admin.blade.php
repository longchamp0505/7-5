@foreach($accounts as $account)
<div id="w-node-_6dcdb1b9-8a40-1efa-4aa4-1e4fc746eb49-26605386" 
     class="w-layout-layout quick-stack-3 wf-layout-layout">

    {{-- ヘッダー --}}
    <div class="w-layout-cell"><div>ID</div></div>
    <div class="w-layout-cell"><div>ユーザー名</div></div>
    <div class="w-layout-cell cell-2"><div>メールアドレス</div></div>
    <div class="w-layout-cell"><div>電話番号</div></div>
    <div class="w-layout-cell"><div>郵便番号</div></div>
    <div class="w-layout-cell cell"><div>住所</div></div>
    <div class="w-layout-cell"><div>ユーザー種別</div></div>
    <div class="w-layout-cell"><div></div></div>

    {{-- データ行 --}}
    <div class="w-layout-cell"><div>{{ $account->id }}</div></div>
    <div class="w-layout-cell"><div>{{ $account->name }}</div></div>
    <div class="w-layout-cell"><div>{{ $account->email }}</div></div>
    <div class="w-layout-cell"><div>{{ $account->tel }}</div></div>
    <div class="w-layout-cell"><div>{{ $account->post }}</div></div>
    <div class="w-layout-cell"><div>{{ $account->address }}</div></div>
    <div class="w-layout-cell"><div>{{ $account->type }}</div></div>
    <div class="w-layout-cell">
        @php
            // type を admin/user に変換
            $accountType = ($account->type === '管理者') ? 'admin' : 'user';
        @endphp
        <a href="{{ route('admin.users.edit', ['type' => $accountType, 'id' => $account->id]) }}" class="button-13 w-button">編集</a>
    </div>
</div>
@endforeach
