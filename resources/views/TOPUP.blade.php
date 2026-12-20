<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TopUp Game</title>
    <style>
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;
            background:#f3f4f6;
            color:#1f2937;
            font-size:14px;
            line-height:1.45;
        }
        .topbar{
            position:sticky;
            top:0;
            z-index:20;
            background:#1e293b;
            color:#fff;
            border-bottom:3px solid #2563eb;
        }
        .topbar-inner{
            max-width:1100px;
            margin:0 auto;
            padding:12px 18px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        }
        .brand{font-size:17px;font-weight:700;letter-spacing:0.2px;color:#fff;text-decoration:none;}
        .brand span{color:#60a5fa;}
        .nav-right{display:flex;align-items:center;gap:8px;font-size:13px;flex-wrap:wrap;}
        .user-pill{background:#334155;padding:5px 10px;border-radius:4px;color:#e2e8f0;}
        .cart-link{
            background:#2563eb;
            color:#fff;
            border:1px solid #3b82f6;
            padding:5px 11px;
            border-radius:4px;
            font-size:12px;
            font-weight:600;
            cursor:pointer;
        }
        .cart-link:hover{background:#1d4ed8;}
        .wrap{max-width:1100px;margin:20px auto 32px auto;padding:0 18px;}
        .main-grid{
            display:grid;
            grid-template-columns:1.55fr 1fr;
            gap:16px;
            align-items:start;
        }
        @media (max-width:860px){
            .main-grid{grid-template-columns:1fr;}
        }
        .sticky-side{position:sticky;top:72px;}
        .card{
            background:#fff;
            border:1px solid #d8dee6;
            border-radius:6px;
            padding:18px;
            margin-bottom:16px;
            box-shadow:0 1px 2px rgba(15,23,42,0.04);
        }
        .card-title{
            margin:0 0 14px 0;
            font-size:15px;
            font-weight:700;
            color:#0f172a;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:8px;
        }
        .card-title-left{display:flex;align-items:center;gap:8px;}
        .step-num{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:22px;
            height:22px;
            background:#1e293b;
            color:#fff;
            border-radius:4px;
            font-size:12px;
            font-weight:700;
            flex-shrink:0;
        }
        .tabs{display:flex;border-bottom:1px solid #d8dee6;margin-bottom:14px;gap:4px;}
        .tab{
            padding:8px 16px;
            background:transparent;
            color:#475569;
            border:none;
            border-bottom:2px solid transparent;
            border-radius:0;
            cursor:pointer;
            font-weight:600;
            font-size:13px;
        }
        .tab:hover{color:#0f172a;}
        .tab.active{color:#2563eb;border-bottom-color:#2563eb;}
        .auth-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px;}
        .auth-wrap{max-width:520px;}
        .games-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(185px,1fr));
            gap:10px;
        }
        .game-card{
            display:flex;
            align-items:center;
            gap:11px;
            border:1px solid #cbd5e1;
            border-radius:6px;
            padding:11px;
            background:#fff;
            cursor:pointer;
            transition:border-color 0.15s,background 0.15s;
        }
        .game-card:hover{border-color:#64748b;background:#f8fafc;}
        .game-card.active{border-color:#2563eb;background:#eff6ff;box-shadow:0 0 0 1px #2563eb;}
        .game-icon{
            width:40px;
            height:40px;
            border-radius:6px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
            font-size:13px;
            color:#fff;
            flex-shrink:0;
            background:#334155;
        }
        .game-name{font-weight:700;color:#0f172a;font-size:13px;}
        .game-slug{font-size:11px;color:#64748b;}
        .products-grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(155px,1fr));
            gap:9px;
        }
        .product-card{
            border:1px solid #cbd5e1;
            border-radius:6px;
            padding:11px;
            background:#fff;
            cursor:pointer;
            transition:border-color 0.15s,background 0.15s;
        }
        .product-card:hover{border-color:#64748b;background:#f8fafc;}
        .product-card.active{border-color:#2563eb;background:#eff6ff;box-shadow:0 0 0 1px #2563eb;}
        .product-name{font-weight:600;color:#0f172a;font-size:13px;}
        .product-price{margin-top:4px;font-weight:700;color:#2563eb;font-size:13px;}
        .summary-bar{
            background:#f8fafc;
            border:1px solid #d8dee6;
            border-radius:5px;
            padding:10px 12px;
            margin-bottom:12px;
            font-size:13px;
        }
        .form-row{display:flex;gap:12px;flex-wrap:wrap;}
        .field{margin-bottom:12px;flex:1;min-width:180px;}
        .field label{display:block;margin-bottom:4px;font-weight:600;font-size:12px;color:#334155;}
        input,select{
            width:100%;
            padding:8px 10px;
            border:1px solid #cbd5e1;
            border-radius:5px;
            font-size:13px;
            background:#fff;
            color:#1f2937;
        }
        input:focus,select:focus{outline:none;border-color:#2563eb;}
        button{
            padding:8px 14px;
            border:1px solid #2563eb;
            border-radius:5px;
            font-size:13px;
            font-weight:600;
            cursor:pointer;
            background:#2563eb;
            color:#fff;
        }
        button:hover{background:#1d4ed8;border-color:#1d4ed8;}
        button:disabled{opacity:0.55;cursor:not-allowed;}
        button.sec{background:#fff;color:#1e293b;border-color:#cbd5e1;}
        button.sec:hover{background:#f1f5f9;}
        button.danger{background:#fff;color:#b91c1c;border-color:#fecaca;}
        button.danger:hover{background:#fef2f2;}
        button.nav-btn{background:#334155;border-color:#475569;color:#fff;padding:5px 10px;font-size:12px;}
        button.nav-btn:hover{background:#475569;}
        button.sm{padding:4px 9px;font-size:12px;}
        button.qty-btn{padding:2px 8px;font-size:12px;background:#f8fafc;color:#0f172a;border-color:#cbd5e1;}
        button.qty-btn:hover{background:#e2e8f0;}
        button.ok-btn{background:#15803d;border-color:#15803d;}
        button.ok-btn:hover{background:#166534;}
        .msg{margin-top:8px;font-size:13px;color:#b91c1c;min-height:18px;}
        .msg.ok{color:#15803d;}
        .hidden{display:none;}
        .cart-list{display:flex;flex-direction:column;gap:10px;}
        .cart-item{
            border:1px solid #e2e8f0;
            border-radius:5px;
            padding:10px;
            background:#f8fafc;
        }
        .cart-item-top{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;}
        .cart-item-title{font-weight:700;font-size:13px;color:#0f172a;}
        .cart-item-meta{font-size:12px;color:#64748b;margin-top:2px;}
        .cart-item-bottom{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-top:9px;
            padding-top:8px;
            border-top:1px dashed #cbd5e1;
            gap:8px;
        }
        .qty-box{display:flex;align-items:center;gap:6px;}
        .qty-val{min-width:20px;text-align:center;font-weight:700;font-size:13px;}
        .cart-total-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin:14px 0 12px 0;
            padding-top:12px;
            border-top:2px solid #e2e8f0;
            font-size:15px;
            font-weight:700;
            color:#0f172a;
        }
        .cart-actions{display:flex;gap:8px;flex-wrap:wrap;}
        .cart-actions button.primary{flex:1;}
        .table-wrap{overflow-x:auto;}
        table{width:100%;border-collapse:collapse;font-size:13px;}
        th,td{border-bottom:1px solid #e2e8f0;padding:9px 8px;text-align:left;vertical-align:middle;}
        th{background:#f8fafc;color:#475569;font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.3px;}
        .badge{
            display:inline-block;
            padding:2px 8px;
            border-radius:4px;
            font-size:11px;
            font-weight:700;
            text-transform:uppercase;
            border:1px solid transparent;
        }
        .badge-pending{background:#fef3c7;color:#92400e;border-color:#fde68a;}
        .badge-paid{background:#dbeafe;color:#1e40af;border-color:#bfdbfe;}
        .badge-completed{background:#dcfce7;color:#166534;border-color:#bbf7d0;}
        .inline-bar{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;}
        .inline-bar .field{margin-bottom:0;max-width:260px;}
        .admin-box{border-left:4px solid #0f172a;}
        .muted{color:#64748b;font-size:13px;}
        .mono{font-family:Consolas,monospace;font-size:12px;}
        .empty-box{
            border:1px dashed #cbd5e1;
            border-radius:5px;
            padding:18px 12px;
            text-align:center;
            color:#64748b;
            font-size:13px;
            background:#f8fafc;
        }
        footer{
            max-width:1100px;
            margin:0 auto 28px auto;
            padding:14px 18px 0 18px;
            border-top:1px solid #d8dee6;
            color:#64748b;
            font-size:12px;
            display:flex;
            justify-content:space-between;
            flex-wrap:wrap;
            gap:8px;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="/">TopUp<span>Game</span></a>
            <div class="nav-right">
                <button class="cart-link" onclick="scrollToEl('cart-section')">Keranjang (<span id="nav-cart-count">0</span>)</button>
                <span id="user-info" class="user-pill">belum login</span>
                <button id="btn-logout" class="nav-btn hidden" onclick="logout()">Logout</button>
            </div>
        </div>
    </header>

    <main class="wrap">
        <section id="auth-section" class="card">
            <div class="tabs">
                <button id="tab-login" class="tab active" onclick="switchAuthTab('login')">Masuk</button>
                <button id="tab-register" class="tab" onclick="switchAuthTab('register')">Daftar Akun</button>
            </div>

            <div id="form-login" class="auth-wrap">
                <div class="auth-grid">
                    <div class="field" style="margin-bottom:0;">
                        <label for="login-email">Email</label>
                        <input id="login-email" type="email" placeholder="nama@email.com">
                    </div>
                    <div class="field" style="margin-bottom:0;">
                        <label for="login-pass">Password</label>
                        <input id="login-pass" type="password" placeholder="password">
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <button onclick="login()">Login</button>
                </div>
                <div id="login-msg" class="msg"></div>
            </div>

            <div id="form-register" class="auth-wrap hidden">
                <div class="auth-grid">
                    <div class="field" style="margin-bottom:0;">
                        <label for="reg-name">Nama</label>
                        <input id="reg-name" type="text" placeholder="nama lengkap">
                    </div>
                    <div class="field" style="margin-bottom:0;">
                        <label for="reg-email">Email</label>
                        <input id="reg-email" type="email" placeholder="nama@email.com">
                    </div>
                    <div class="field" style="margin-bottom:0;">
                        <label for="reg-pass">Password</label>
                        <input id="reg-pass" type="password" placeholder="minimal 6 karakter">
                    </div>
                    <div class="field" style="margin-bottom:0;">
                        <label for="reg-pass2">Ulangi Password</label>
                        <input id="reg-pass2" type="password" placeholder="ulangi password">
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <button onclick="register()">Register</button>
                </div>
                <div id="reg-msg" class="msg"></div>
            </div>
        </section>

        <div class="main-grid">
            <div>
                <section class="card">
                    <h3 class="card-title"><span class="card-title-left"><span class="step-num">1</span> Pilih Game</span></h3>
                    <div id="games-list" class="games-grid muted">memuat data game...</div>
                </section>

                <section id="products-section" class="card hidden">
                    <h3 class="card-title"><span class="card-title-left"><span class="step-num">2</span> Pilih Nominal (<span id="selected-game-name">-</span>)</span></h3>
                    <div id="products-list" class="products-grid"></div>
                </section>

                <section id="checkout-section" class="card hidden">
                    <h3 class="card-title"><span class="card-title-left"><span class="step-num">3</span> Data Akun & Tambah ke Keranjang</span></h3>
                    <div class="summary-bar">
                        Produk: <strong id="selected-product-label">-</strong>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="game-user-id">ID Akun Game</label>
                            <input id="game-user-id" type="text" placeholder="contoh: 123456789">
                        </div>
                        <div class="field">
                            <label for="game-server">Server (opsional)</label>
                            <input id="game-server" type="text" placeholder="contoh: 2041">
                        </div>
                    </div>
                    <button onclick="addToCart()">Tambah ke Keranjang</button>
                    <div id="order-msg" class="msg"></div>
                </section>
            </div>

            <aside class="sticky-side">
                <section id="cart-section" class="card">
                    <h3 class="card-title">
                        <span>Keranjang Belanja</span>
                        <span class="muted" id="cart-count-label">0 item</span>
                    </h3>
                    <div id="cart-list"></div>
                    <div id="cart-footer" class="hidden">
                        <div class="cart-total-row">
                            <span>Total</span>
                            <span id="cart-total">Rp 0</span>
                        </div>
                        <div class="cart-actions">
                            <button class="sec" onclick="clearCart()">Kosongkan</button>
                            <button id="btn-checkout" class="primary" onclick="checkoutCart()">Checkout Keranjang</button>
                        </div>
                    </div>
                    <div id="cart-msg" class="msg"></div>
                </section>
            </aside>
        </div>

        <section id="history-section" class="card hidden">
            <h3 class="card-title">Riwayat Transaksi</h3>
            <div class="inline-bar" style="margin-bottom:12px;">
                <div class="field">
                    <label for="pay-method">Metode Pembayaran</label>
                    <select id="pay-method"></select>
                </div>
                <button class="sec sm" onclick="loadHistory()">Refresh</button>
            </div>
            <div id="history-msg" class="msg" style="margin-bottom:8px;"></div>
            <div id="history-list" class="table-wrap muted">memuat riwayat...</div>
        </section>

        <section id="admin-section" class="card admin-box hidden">
            <h3 class="card-title">Panel Admin - Verifikasi Transaksi</h3>
            <p class="muted" style="margin:0 0 10px 0;">Masukkan ID transaksi yang sudah berstatus <strong>paid</strong> untuk diubah jadi <strong>completed</strong>.</p>
            <div class="inline-bar">
                <div class="field" style="max-width:200px;">
                    <label for="verify-id">ID Transaksi</label>
                    <input id="verify-id" type="number" placeholder="contoh: 1">
                </div>
                <button class="ok-btn" onclick="verifyTransaction()">Verifikasi</button>
            </div>
            <div id="admin-msg" class="msg"></div>
        </section>
    </main>

    <footer>
        <span>TopUp Game - Proyek Pemrograman Berbasis Web</span>
        <span>Laravel 12 &amp; MySQL</span>
    </footer>

    <script>
        const api='/api';
        const CART_KEY='topup_cart';
        let selectedGame=null;
        let selectedProduct=null;
        let paymentMethods=[];

        const iconColors={
            'mobile-legends':'#1d4ed8',
            'free-fire':'#b45309',
            'genshin-impact':'#0f766e'
        };

        function esc(s){
            return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        }
        function getToken(){return localStorage.getItem('token');}
        function authHeaders(){
            return {'Authorization':'Bearer '+getToken(),'Accept':'application/json','Content-Type':'application/json'};
        }
        function formatRp(n){
            return 'Rp '+Number(n||0).toLocaleString('id-ID');
        }
        function getInitials(name){
            return (name||'G').split(' ').slice(0,2).map(w=>w[0]).join('').toUpperCase();
        }
        function setMsg(id,text,ok=false){
            const el=document.getElementById(id);
            el.textContent=text||'';
            el.className='msg'+(ok?' ok':'');
        }
        function scrollToEl(id){
            const el=document.getElementById(id);
            if(el){el.scrollIntoView({behavior:'smooth',block:'start'});}
        }
        function switchAuthTab(mode){
            const isLogin=mode==='login';
            document.getElementById('tab-login').classList.toggle('active',isLogin);
            document.getElementById('tab-register').classList.toggle('active',!isLogin);
            document.getElementById('form-login').classList.toggle('hidden',!isLogin);
            document.getElementById('form-register').classList.toggle('hidden',isLogin);
        }

        function getCart(){
            try{
                const raw=localStorage.getItem(CART_KEY);
                const parsed=raw?JSON.parse(raw):[];
                return Array.isArray(parsed)?parsed:[];
            }catch(e){
                return [];
            }
        }
        function saveCart(items){
            localStorage.setItem(CART_KEY,JSON.stringify(items));
            renderCart();
        }
        function renderCart(){
            const items=getCart();
            const listEl=document.getElementById('cart-list');
            const footerEl=document.getElementById('cart-footer');
            const totalQty=items.reduce((sum,it)=>sum+(it.qty||1),0);
            const totalPrice=items.reduce((sum,it)=>sum+(Number(it.price)||0)*(it.qty||1),0);

            document.getElementById('nav-cart-count').textContent=totalQty;
            document.getElementById('cart-count-label').textContent=totalQty+' item';

            if(!items.length){
                listEl.innerHTML='<div class="empty-box">Keranjang masih kosong. Pilih game dan nominal lalu klik Tambah ke Keranjang.</div>';
                footerEl.classList.add('hidden');
                return;
            }

            footerEl.classList.remove('hidden');
            document.getElementById('cart-total').textContent=formatRp(totalPrice);
            listEl.innerHTML='<div class="cart-list">'+items.map((it,idx)=>{
                const akun=esc(it.game_user_id)+(it.server?' ('+esc(it.server)+')':'');
                const sub=(Number(it.price)||0)*(it.qty||1);
                return '<div class="cart-item">'+
                    '<div class="cart-item-top">'+
                        '<div>'+
                            '<div class="cart-item-title">'+esc(it.game_name)+' - '+esc(it.product_name)+'</div>'+
                            '<div class="cart-item-meta">ID: '+akun+' | '+formatRp(it.price)+' / item</div>'+
                        '</div>'+
                        '<button class="danger sm" onclick="removeCartItem('+idx+')">Hapus</button>'+
                    '</div>'+
                    '<div class="cart-item-bottom">'+
                        '<div class="qty-box">'+
                            '<button class="qty-btn" onclick="changeQty('+idx+',-1)">-</button>'+
                            '<span class="qty-val">'+(it.qty||1)+'</span>'+
                            '<button class="qty-btn" onclick="changeQty('+idx+',1)">+</button>'+
                        '</div>'+
                        '<strong>'+formatRp(sub)+'</strong>'+
                    '</div>'+
                '</div>';
            }).join('')+'</div>';
        }
        function addToCart(){
            setMsg('order-msg','');
            setMsg('cart-msg','');
            if(!selectedGame||!selectedProduct){
                setMsg('order-msg','pilih game dan nominal dulu');
                return;
            }
            const gameUserId=document.getElementById('game-user-id').value.trim();
            const server=document.getElementById('game-server').value.trim();
            if(!gameUserId){
                setMsg('order-msg','id akun game wajib diisi');
                return;
            }

            const items=getCart();
            const existing=items.find(it=>
                it.product_id===selectedProduct.id &&
                it.game_user_id===gameUserId &&
                (it.server||'')===server
            );
            if(existing){
                existing.qty=(existing.qty||1)+1;
            }else{
                items.push({
                    product_id:selectedProduct.id,
                    game_name:selectedGame.name,
                    product_name:selectedProduct.name,
                    price:Number(selectedProduct.price),
                    game_user_id:gameUserId,
                    server:server,
                    qty:1
                });
            }
            saveCart(items);
            setMsg('order-msg','ditambahkan ke keranjang: '+selectedProduct.name,true);
        }
        function changeQty(idx,delta){
            const items=getCart();
            if(!items[idx]){return;}
            const next=(items[idx].qty||1)+delta;
            if(next<=0){
                items.splice(idx,1);
            }else{
                items[idx].qty=next;
            }
            saveCart(items);
        }
        function removeCartItem(idx){
            const items=getCart();
            items.splice(idx,1);
            saveCart(items);
        }
        function clearCart(){
            saveCart([]);
            setMsg('cart-msg','');
        }
        async function checkoutCart(){
            setMsg('cart-msg','');
            if(!getToken()){
                setMsg('cart-msg','login dulu sebelum checkout keranjang');
                scrollToEl('auth-section');
                return;
            }
            const items=getCart();
            if(!items.length){
                setMsg('cart-msg','keranjang masih kosong');
                return;
            }

            const btn=document.getElementById('btn-checkout');
            btn.disabled=true;
            btn.textContent='Memproses...';

            const codes=[];
            let lastId=null;
            try{
                for(const it of items){
                    const count=it.qty||1;
                    for(let i=0;i<count;i++){
                        const res=await fetch(api+'/transactions',{
                            method:'POST',
                            headers:authHeaders(),
                            body:JSON.stringify({
                                product_id:it.product_id,
                                game_user_id:it.game_user_id,
                                server:it.server||null
                            })
                        });
                        const json=await res.json();
                        if(!res.ok){
                            throw new Error(json.message||'gagal checkout '+it.product_name);
                        }
                        codes.push(json.data.code);
                        lastId=json.data.id;
                    }
                }
                saveCart([]);
                if(lastId){document.getElementById('verify-id').value=lastId;}
                setMsg('cart-msg','berhasil checkout '+codes.length+' transaksi: '+codes.join(', '),true);
                await loadHistory();
                scrollToEl('history-section');
            }catch(err){
                setMsg('cart-msg',err.message||'gagal checkout keranjang');
            }finally{
                btn.disabled=false;
                btn.textContent='Checkout Keranjang';
            }
        }

        async function loadMe(){
            const token=getToken();
            if(!token){
                document.getElementById('user-info').textContent='belum login';
                document.getElementById('btn-logout').classList.add('hidden');
                document.getElementById('auth-section').classList.remove('hidden');
                document.getElementById('history-section').classList.add('hidden');
                document.getElementById('admin-section').classList.add('hidden');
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
            document.getElementById('admin-section').classList.toggle('hidden',u.role!=='admin');
            loadPaymentMethods();
            loadHistory();
        }

        async function login(){
            setMsg('login-msg','');
            const res=await fetch(api+'/login',{
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json'},
                body:JSON.stringify({
                    email:document.getElementById('login-email').value,
                    password:document.getElementById('login-pass').value
                })
            });
            const data=await res.json();
            if(!res.ok){setMsg('login-msg',data.message||'gagal login');return;}
            localStorage.setItem('token',data.token);
            loadMe();
        }

        async function register(){
            setMsg('reg-msg','');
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
            if(!res.ok){setMsg('reg-msg',data.message||'gagal daftar');return;}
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
                const json=await res.json();
                const items=Array.isArray(json)?json:(json.data||[]);
                if(!items.length){box.textContent='belum ada data game';return;}
                box.classList.remove('muted');
                box.innerHTML='';
                items.forEach(g=>{
                    const color=iconColors[g.slug]||'#334155';
                    const div=document.createElement('div');
                    div.className='game-card';
                    div.innerHTML=
                        '<div class="game-icon" style="background:'+color+';">'+esc(getInitials(g.name))+'</div>'+
                        '<div><div class="game-name">'+esc(g.name)+'</div><div class="game-slug">'+esc(g.slug)+'</div></div>';
                    div.onclick=()=>selectGame(g,div);
                    box.appendChild(div);
                });
            }catch(e){
                box.textContent='gagal memuat katalog';
            }
        }

        async function selectGame(game,el){
            selectedGame=game;
            selectedProduct=null;
            document.querySelectorAll('#games-list .game-card').forEach(x=>x.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('selected-game-name').textContent=game.name;
            document.getElementById('products-section').classList.remove('hidden');
            document.getElementById('checkout-section').classList.add('hidden');
            setMsg('order-msg','');

            const box=document.getElementById('products-list');
            box.textContent='memuat nominal...';
            const res=await fetch(api+'/games/'+game.id+'/products',{headers:{'Accept':'application/json'}});
            const json=await res.json();
            const items=json.data||[];
            if(!items.length){box.textContent='belum ada nominal';return;}
            box.innerHTML='';
            items.forEach(p=>{
                const div=document.createElement('div');
                div.className='product-card';
                div.innerHTML='<div class="product-name">'+esc(p.name)+'</div><div class="product-price">'+formatRp(p.price)+'</div>';
                div.onclick=()=>selectProduct(p,div);
                box.appendChild(div);
            });
        }

        function selectProduct(product,el){
            selectedProduct=product;
            document.querySelectorAll('#products-list .product-card').forEach(x=>x.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('selected-product-label').textContent=selectedGame.name+' - '+product.name+' ('+formatRp(product.price)+')';
            document.getElementById('checkout-section').classList.remove('hidden');
            setMsg('order-msg','');
        }

        async function loadPaymentMethods(){
            const sel=document.getElementById('pay-method');
            const res=await fetch(api+'/payment-methods',{headers:{'Accept':'application/json'}});
            if(!res.ok){return;}
            const json=await res.json();
            paymentMethods=json.data||[];
            sel.innerHTML=paymentMethods.map(m=>'<option value="'+m.id+'">'+esc(m.name)+'</option>').join('');
        }

        async function loadHistory(){
            const box=document.getElementById('history-list');
            const res=await fetch(api+'/transactions/me',{headers:authHeaders()});
            if(!res.ok){box.textContent='gagal memuat riwayat';return;}
            const json=await res.json();
            const items=json.data||[];
            if(!items.length){box.classList.add('muted');box.textContent='belum ada transaksi';return;}

            box.classList.remove('muted');
            let html='<table><thead><tr><th>ID</th><th>Kode</th><th>Produk</th><th>Akun</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
            items.forEach(t=>{
                const prod=t.product?esc(t.product.name):'-';
                const akun=esc(t.game_user_id)+(t.server?' ('+esc(t.server)+')':'');
                const cls='badge-'+(t.status||'pending');
                const btn=t.status==='pending'
                    ?'<button class="sm" onclick="payTransaction('+t.id+')">Bayar</button>'
                    :'<span class="muted">-</span>';
                html+='<tr><td>'+t.id+'</td><td class="mono">'+esc(t.code)+'</td><td>'+prod+'</td><td>'+akun+'</td><td>'+formatRp(t.total)+'</td><td><span class="badge '+cls+'">'+esc(t.status)+'</span></td><td>'+btn+'</td></tr>';
            });
            html+='</tbody></table>';
            box.innerHTML=html;
        }

        async function payTransaction(id){
            setMsg('history-msg','');
            const methodId=document.getElementById('pay-method').value;
            if(!methodId){setMsg('history-msg','metode pembayaran belum tersedia');return;}
            const res=await fetch(api+'/transactions/'+id+'/pay',{
                method:'POST',
                headers:authHeaders(),
                body:JSON.stringify({payment_method_id:Number(methodId)})
            });
            const json=await res.json();
            if(!res.ok){setMsg('history-msg',json.message||'gagal bayar');return;}
            setMsg('history-msg','transaksi #'+id+' sudah dibayar (paid)',true);
            loadHistory();
        }

        async function verifyTransaction(){
            setMsg('admin-msg','');
            const id=document.getElementById('verify-id').value;
            if(!id){setMsg('admin-msg','isi id transaksi dulu');return;}
            const res=await fetch(api+'/admin/transactions/'+id+'/verify',{
                method:'POST',
                headers:authHeaders()
            });
            const json=await res.json();
            if(!res.ok){setMsg('admin-msg',json.message||'gagal verifikasi');return;}
            setMsg('admin-msg','transaksi #'+id+' selesai (completed)',true);
            loadHistory();
        }

        renderCart();
        loadMe();
        loadGames();
    </script>
</body>
</html>
