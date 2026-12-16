document.addEventListener('DOMContentLoaded', () => {
  const tiles = [...document.querySelectorAll('.product-tile')];
  const search = document.getElementById('productSearch');
  if (search) search.addEventListener('input', () => {
    const q = search.value.toLowerCase();
    tiles.forEach(t => t.hidden = !t.dataset.name.toLowerCase().includes(q));
  });
  const cart = new Map();
  const cartItems = document.getElementById('cartItems');
  const totalEl = document.getElementById('cartTotal');
  const cartData = document.getElementById('cartData');
  const paid = document.getElementById('paidInput');
  const money = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  function render() {
    if (!cartItems) return;
    let total = 0;
    if (!cart.size) cartItems.innerHTML = '<p class="empty">Belum ada barang dipilih.</p>';
    else {
      cartItems.innerHTML = '';
      cart.forEach(item => {
        const subtotal = item.price * item.qty; total += subtotal;
        const row = document.createElement('div'); row.className='cart-row';
        const info=document.createElement('div');
        const name=document.createElement('b'); name.textContent=item.name;
        const price=document.createElement('small'); price.textContent=money(item.price)+' / item';
        info.append(name,price);
        const controls=document.createElement('div'); controls.className='qty-control';
        const minus=document.createElement('button'); minus.type='button'; minus.textContent='−'; minus.setAttribute('aria-label','Kurangi');
        const qty=document.createElement('span'); qty.textContent=item.qty;
        const plus=document.createElement('button'); plus.type='button'; plus.textContent='+'; plus.setAttribute('aria-label','Tambah');
        const sub=document.createElement('strong'); sub.textContent=money(subtotal);
        minus.onclick=()=>{item.qty--; if(item.qty<=0)cart.delete(item.id);render();};
        plus.onclick=()=>{if(item.qty<item.stock)item.qty++;render();};
        controls.append(minus,qty,plus); row.append(info,controls,sub); cartItems.append(row);
      });
    }
    totalEl.textContent=money(total);
    cartData.value=JSON.stringify([...cart.values()].map(({id,qty})=>({id,qty})));
    if(paid) paid.min=total;
  }
  tiles.forEach(tile => tile.addEventListener('click', () => {
    const id=Number(tile.dataset.id), stock=Number(tile.dataset.stock);
    const item=cart.get(id) || {id,name:tile.dataset.name,price:Number(tile.dataset.price),stock,qty:0};
    if(item.qty<stock)item.qty++;
    cart.set(id,item); render();
  }));
  document.getElementById('clearCart')?.addEventListener('click',()=>{cart.clear();render();});
  document.getElementById('checkoutForm')?.addEventListener('submit',e=>{
    if(!cart.size){e.preventDefault();alert('Keranjang masih kosong.');return;}
    const total=[...cart.values()].reduce((sum,i)=>sum+i.price*i.qty,0);
    if(Number(paid.value)<total){e.preventDefault();alert('Pembayaran kurang dari total belanja.');}
  });
  render();
});
