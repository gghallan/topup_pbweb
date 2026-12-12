<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>topup game</title>
    <style>
        body{font-family:sans-serif;max-width:860px;margin:24px auto;padding:0 16px;background:#f7f7f7;color:#222;}
        .nav{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:#fff;border:1px solid #ddd;border-radius:6px;margin-bottom:20px;}
        .card{background:#fff;border:1px solid #ddd;border-radius:6px;padding:16px;margin-bottom:16px;}
        .row{display:flex;gap:12px;flex-wrap:wrap;}
        .box{border:1px solid #ddd;padding:12px;border-radius:6px;min-width:180px;background:#fafafa;}
        input,button{padding:8px 10px;border:1px solid #ccc;border-radius:4px;font-size:14px;}
        button{cursor:pointer;background:#222;color:#fff;border-color:#222;}
        button.sec{background:#fff;color:#222;}
        .msg{margin-top:8px;font-size:13px;color:#b00;}
        .ok{color:#070;}
        .hidden{display:none;}
    </style>
</head>
<body>
    <div class="nav">
        <strong>topup game</strong>
        <div id="user-bar">
            <span id="user-info">belum login</span>
            <button id="btn-logout" class="sec hidden" onclick="logout()">logout</button>
        </div>
    </div>

    <div id="auth-section" class="card">
        <h3>login / register</h3>
        <div class="row">
            <div style="flex:1;min-width:240px;">
                <p><strong>masuk</strong></p>
                <input id="login-email" type="email" placeholder="email" style="width:90%;margin-bottom:8px;"><br>
                <input id="login-pass" type="password" placeholder="password" style="width:90%;margin-bottom:8px;"><br>
                <button onclick="login()">login</button>
                <div id="login-msg" class="msg"></div>
            </div>
            <div style="flex:1;min-width:240px;">
                <p><strong>daftar baru</strong></p>
                <input id="reg-name" type="text" placeholder="nama" style="width:90%;margin-bottom:8px;"><br>
                <input id="reg-email" type="email" placeholder="email" style="width:90%;margin-bottom:8px;"><br>
                <input id="reg-pass" type="password" placeholder="password" style="width:90%;margin-bottom:8px;"><br>
                <input id="reg-pass2" type="password" placeholder="ulangi password" style="width:90%;margin-bottom:8px;"><br>
                <button onclick="register()">register</button>
                <div id="reg-msg" class="msg"></div>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>daftar game</h3>
        <div id="games-list" class="row">memuat data game...</div>
    </div>

    <div id="history-section" class="card hidden">
        <h3>riwayat transaksi</h3>
        <div id="history-list">memuat riwayat...</div>
    </div>

    <script>
        const api='/api';
        function getToken(){return localStorage.getItem('token');}

        async function loadMe(){
            const token=getToken();
            if(!token){
                document.getElementById('user-info').textContent='belum login';
                document.getElementById('btn-logout').classList.add('hidden');
                document.getElementById('auth-section').classList.remove('hidden');
                document.getElementById('history-section').classList.add('hidden');
                return;
            }
            const res=await fetch(api+'/me',{headers:{'Authorization':'Bearer '+token,'Accept':'application/json'}});
            if(!res.ok){
                localStorage.removeItem('token');
                loadMe();
                return;
            }
            const u=await res.json();
            document.getElementById('user-info').textContent=u.name+' ('+u.role+')';
            document.getElementById('btn-logout').classList.remove('hidden');
            document.getElementById('auth-section').classList.add('hidden');
            document.getElementById('history-section').classList.remove('hidden');
            loadHistory();
        }

        async function login(){
            const msg=document.getElementById('login-msg');
            msg.textContent='';
            const res=await fetch(api+'/login',{
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json'},
                body:JSON.stringify({
                    email:document.getElementById('login-email').value,
                    password:document.getElementById('login-pass').value
                })
            });
            const data=await res.json();
            if(!res.ok){msg.textContent=data.message||'gagal login';return;}
            localStorage.setItem('token',data.token);
            loadMe();
        }

        async function register(){
            const msg=document.getElementById('reg-msg');
            msg.textContent='';
            const res=await fetch(api+'/register',{
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json'},
                body:JSON.stringify({
                    name:document.getElementById('reg-name').value,
                    email:document.getElementById('reg-email').value,
                    password:document.getElementById('reg-pass').value,
                    password_confirmation:document.getElementById('reg-pass2').value
                })
            });
            const data=await res.json();
            if(!res.ok){msg.textContent=data.message||'gagal daftar';return;}
            localStorage.setItem('token',data.token);
            loadMe();
        }

        async function logout(){
            const token=getToken();
            if(token){
                await fetch(api+'/logout',{method:'POST',headers:{'Authorization':'Bearer '+token,'Accept':'application/json'}});
            }
            localStorage.removeItem('token');
            loadMe();
        }

        async function loadGames(){
            const box=document.getElementById('games-list');
            try{
                const res=await fetch(api+'/games',{headers:{'Accept':'application/json'}});
                if(!res.ok){box.textContent='katalog game belum tersedia';return;}
                const data=await res.json();
                const items=Array.isArray(data)?data:(data.data||[]);
                if(!items.length){box.textContent='belum ada data game';return;}
                box.innerHTML=items.map(g=>'<div class="box"><strong>'+(g.name||g.nama||'game')+'</strong></div>').join('');
            }catch(e){
                box.textContent='gagal memuat katalog';
            }
        }

        async function loadHistory(){
            const box=document.getElementById('history-list');
            const token=getToken();
            try{
                const res=await fetch(api+'/transactions/me',{headers:{'Authorization':'Bearer '+token,'Accept':'application/json'}});
                if(!res.ok){box.textContent='riwayat transaksi belum tersedia';return;}
                const data=await res.json();
                const items=Array.isArray(data)?data:(data.data||[]);
                if(!items.length){box.textContent='belum ada transaksi';return;}
                box.innerHTML=items.map(t=>'<div class="box">#'+t.id+' - '+(t.status||'-')+'</div>').join('');
            }catch(e){
                box.textContent='gagal memuat riwayat';
            }
        }

        loadMe();
        loadGames();
    </script>
</body>
</html>
