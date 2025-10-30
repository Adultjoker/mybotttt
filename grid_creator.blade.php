{{-- resources/views/grid_creator.blade.php --}}
<div class="bg-slate-800 rounded-lg p-4 shadow-lg max-w-[520px]">
  <h2 class="text-lg font-semibold mb-4 text-slate-100 border-b border-slate-700 pb-2">
    Create Grid
  </h2>

  <div class="flex flex-col gap-4">

    {{-- Symbol + Last price --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">Symbol</label>
      <div class="flex items-center gap-2">
        <input id="gridSymbol" class="bg-slate-700 px-3 py-2 rounded w-full focus:outline-none"
               placeholder="BICOUSDT" value="BICOUSDT">
        <button id="gridRefreshMark"
                class="px-3 py-2 rounded bg-slate-600 hover:bg-slate-500 text-sm">
          Refresh
        </button>
      </div>
      <small id="gridLast" class="text-slate-400 cursor-pointer hover:text-slate-300 transition-colors" title="Click to copy">Last price ≈ —</small>
    </div>

    {{-- Side --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">Side</label>
      <div class="flex gap-2">
        <button id="gridSideBuy"
                class="grid-side px-3 py-2 rounded flex-1 text-sm bg-green-600 text-white">
          BUY
        </button>
        <button id="gridSideSell"
                class="grid-side px-3 py-2 rounded flex-1 text-sm bg-slate-700 hover:bg-slate-600">
          SELL
        </button>
      </div>
    </div>

    {{-- Start price --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">Start price</label>
      <input id="gridStart"
             type="number" step="0.00001" inputmode="decimal"
             class="bg-slate-700 px-3 py-2 rounded w-full focus:outline-none"
             placeholder="0.00000">
      <small id="gridEndHint" class="text-slate-400">Final price ≈ —</small>
    </div>

    {{-- Orders count --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">Orders count</label>
      <input id="gridCount"
             type="number" step="1" min="1" max="100"
             class="bg-slate-700 px-3 py-2 rounded w-full focus:outline-none"
             placeholder="10">
    </div>

    {{-- Price step (points) --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">Price step (points)</label>
      <div class="flex items-center gap-2">
        <input id="gridStepPts" type="number" step="1" min="1"
               class="bg-slate-700 px-3 py-2 rounded w-full focus:outline-none"
               value="10" placeholder="Points">
        <button class="px-2 py-1 rounded bg-slate-600 hover:bg-slate-500 text-xs"
                data-bump-step="10">+10</button>
        <button class="px-2 py-1 rounded bg-slate-600 hover:bg-slate-500 text-xs"
                data-bump-step="50">+50</button>
      </div>
      <small id="gridStepHint" class="text-slate-400">Step size: —</small>
    </div>

    {{-- Qty per order (coins) + $ hint --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">Qty per order (coins)</label>
      <input id="gridQty"
             type="number" step="1" min="1" inputmode="numeric"
             class="bg-slate-700 px-3 py-2 rounded w-full focus:outline-none"
             placeholder="100">
      <small id="gridQtyHint" class="text-slate-400">— coins ≈ $— (min $5)</small>
    </div>

    {{-- TP (points) --}}
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-slate-300">TP (points)</label>
      <div class="flex items-center gap-2">
        <input id="gridTpPts" type="number" step="1" min="0"
               class="bg-slate-700 px-3 py-2 rounded w-full focus:outline-none"
               value="50" placeholder="Points">
        <button class="px-2 py-1 rounded bg-slate-600 hover:bg-slate-500 text-xs"
                data-bump-tp="50">+50</button>
        <button class="px-2 py-1 rounded bg-slate-600 hover:bg-slate-500 text-xs"
                data-bump-tp="100">+100</button>
      </div>
      <small id="gridTpHint" class="text-slate-400">TP Price: —</small>
    </div>

    {{-- Auto-replay switch --}}
    <div class="flex items-center justify-between bg-slate-750 rounded p-3">
      <div>
        <div class="text-sm font-medium text-slate-300">Auto-replay</div>
        <div class="text-xs text-slate-400">Auto replace orders after execution</div>
      </div>
      <div id="gridReplaySwitch" class="ios-switch" role="switch" aria-checked="false" tabindex="0">
        <div class="ios-switch__bg"></div>
        <div class="ios-switch__dot"></div>
      </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col gap-3">
      <div class="flex gap-2">
        <button id="gridPreview"
                class="flex-1 px-4 py-2 rounded bg-blue-600 hover:bg-blue-500 text-sm font-medium">
          Preview grid
        </button>
        <button id="gridCreate"
                class="flex-1 px-4 py-2 rounded bg-green-600 hover:bg-green-500 text-sm font-medium">
          Create grid
        </button>
      </div>
      <div id="gridMsg" class="text-center text-sm py-2 rounded"></div>
    </div>
  </div>
</div>

{{-- Modal Preview з пагінацією --}}
<div id="gridModal" class="modal-overlay">
  <div class="modal-container max-h-[80vh] w-[95vw] max-w-4xl">
    <div class="modal-header">
      <h3 class="modal-title">Grid Preview - <span id="gridPreviewCount">0</span> orders total</h3>
      <button id="gridModalClose" class="modal-close-btn">✕</button>
    </div>
    <div class="modal-content flex flex-col flex-1 min-h-0 p-4">
      {{-- Контроли пагінації --}}
      <div class="flex items-center justify-between mb-4 p-3 bg-slate-750 rounded-lg">
        <div class="flex items-center gap-4">
          <span class="text-sm text-slate-300">Orders per page:</span>
          <select id="gridPageSize" class="bg-slate-700 text-slate-200 px-3 py-1 rounded border border-slate-600">
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
          </select>
        </div>
        <div class="flex items-center gap-4">
          <button id="gridFirstPage" class="px-3 py-1 rounded bg-slate-700 hover:bg-slate-600 text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled>
            ⟪ First
          </button>
          <button id="gridPrevPage" class="px-3 py-1 rounded bg-slate-700 hover:bg-slate-600 text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled>
            ← Prev
          </button>
          <span class="text-sm text-slate-300 min-w-[100px] text-center">
            Page <span id="gridCurrentPage">1</span> of <span id="gridTotalPages">1</span>
          </span>
          <button id="gridNextPage" class="px-3 py-1 rounded bg-slate-700 hover:bg-slate-600 text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled>
            Next →
          </button>
          <button id="gridLastPage" class="px-3 py-1 rounded bg-slate-700 hover:bg-slate-600 text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled>
            Last ⟫
          </button>
        </div>
        <div class="text-sm text-slate-400">
          Showing <span id="gridShowingRange">0-0</span>
        </div>
      </div>

      {{-- Таблиця --}}
      <div class="flex-1 overflow-auto border border-slate-700 rounded-lg">
        <table class="w-full text-sm">
          <thead class="sticky top-0 bg-slate-800 z-10">
            <tr>
              <th class="text-left p-3 font-medium border-b border-slate-600">#</th>
              <th class="text-left p-3 font-medium border-b border-slate-600">Price</th>
              <th class="text-left p-3 font-medium border-b border-slate-600">TP Price</th>
              <th class="text-left p-3 font-medium border-b border-slate-600">Difference</th>
            </tr>
          </thead>
          <tbody id="gridPreviewBody" class="bg-slate-900"></tbody>
        </table>
      </div>

      {{-- Інформація про пагінацію --}}
      <div class="mt-3 text-center text-sm text-slate-400">
        <span id="gridPageInfo">Showing 0 orders</span>
      </div>
    </div>
    <div class="modal-footer">
      <button id="gridModalClose2" class="px-4 py-2 rounded bg-slate-700 hover:bg-slate-600 text-sm font-medium">
        Close
      </button>
    </div>
  </div>
</div>

<style>
/* helpers */
.bg-slate-750 { background: #1e293b; }
.text-slate-300 { color: #cbd5e1; }
.text-slate-400 { color: #94a3b8; }

/* iOS-like switch */
.ios-switch {
  position: relative;
  width: 50px; height: 28px;
  border-radius: 9999px;
  cursor: pointer; outline: none;
}
.ios-switch__bg {
  width: 100%; height: 100%;
  background: #475569; border-radius: 9999px;
  transition: background .2s;
}
.ios-switch__dot {
  position: absolute; top: 3px; left: 3px;
  width: 22px; height: 22px;
  background: #fff; border-radius: 9999px;
  transition: transform .2s;
}
.ios-switch[aria-checked="true"] .ios-switch__bg { background: #16a34a; }
.ios-switch[aria-checked="true"] .ios-switch__dot { transform: translateX(22px); }

/* Modal */
.modal-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,.8);
  display: none; align-items: center; justify-content: center;
  z-index: 1000; padding: 20px;
}
.modal-overlay.active { display: flex; }
.modal-container {
  background: #0f172a; color: #e2e8f0;
  border-radius: 12px;
  display: flex; flex-direction: column; overflow: hidden;
  box-shadow: 0 25px 50px rgba(0,0,0,.5);
}
.modal-header, .modal-footer {
  padding: 16px 20px; background: #111827;
  display:flex; align-items:center; justify-content:space-between;
  flex-shrink: 0;
}
.modal-title { margin:0; font-weight:600; font-size: 1.1rem; }
.modal-close-btn {
  background: #374151; color:#e5e7eb; border:0; border-radius:8px; 
  padding:8px 12px; cursor:pointer; font-size: 16px;
}
.modal-close-btn:hover { background:#4b5563; }
.modal-content { 
  flex: 1;
  display: flex;
  flex-direction: column;
  min-height: 0;
}

/* Table */
table { 
  border-collapse: collapse; 
  width: 100%;
}
th, td { 
  padding: 12px 16px; 
  border-bottom: 1px solid #1f2937; 
  white-space: nowrap;
}
thead th {
  position: sticky;
  top: 0;
  background: #1e293b;
  border-bottom: 2px solid #334155;
  font-weight: 600;
}
tbody tr:nth-child(odd){ background:#0b1220; }
tbody tr:nth-child(even){ background:#0d1626; }
tbody tr:hover { background:#1e293b; }

/* Active side button states */
.grid-side.active-buy { background:#16a34a !important; color:#fff !important; }
.grid-side.active-sell { background:#dc2626 !important; color:#fff !important; }

/* Copy feedback */
.copy-feedback {
  animation: copyPulse 0.3s ease-in-out;
}

@keyframes copyPulse {
  0% { background-color: transparent; }
  50% { background-color: rgba(34, 197, 94, 0.2); }
  100% { background-color: transparent; }
}

/* Scrollbar styling */
.modal-content::-webkit-scrollbar {
  width: 8px;
}
.modal-content::-webkit-scrollbar-track {
  background: #1e293b;
}
.modal-content::-webkit-scrollbar-thumb {
  background: #475569;
  border-radius: 4px;
}
.modal-content::-webkit-scrollbar-thumb:hover {
  background: #64748b;
}

/* Pagination controls */
select {
  outline: none;
}
select:focus {
  ring: 2px;
  ring-color: #3b82f6;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const POINT = 0.00001;
  const DEC = 5;

  // utils
  const clamp5 = (v)=> (Math.round(Number(v)*1e5)/1e5).toFixed(DEC);
  const num = (v)=> Number(v||0);

  // els
  const el = (id)=>document.getElementById(id);
  const symbolEl = el('gridSymbol');
  const lastEl   = el('gridLast');
  const refreshBtn = el('gridRefreshMark');

  const sideBuyBtn  = el('gridSideBuy');
  const sideSellBtn = el('gridSideSell');

  const startEl  = el('gridStart');
  const countEl  = el('gridCount');
  const stepEl   = el('gridStepPts');
  const stepHint = el('gridStepHint');
  const qtyEl    = el('gridQty');
  const qtyHint  = el('gridQtyHint');

  const tpEl     = el('gridTpPts');
  const tpHint   = el('gridTpHint');

  const replaySw = el('gridReplaySwitch');

  const previewBtn = el('gridPreview');
  const createBtn  = el('gridCreate');
  const msgEl      = el('gridMsg');

  const modal      = el('gridModal');
  const modalClose = el('gridModalClose');
  const modalClose2= el('gridModalClose2');
  const previewBody= el('gridPreviewBody');
  const previewCount = el('gridPreviewCount');

  // Елементи пагінації
  const pageSizeSelect = el('gridPageSize');
  const firstPageBtn = el('gridFirstPage');
  const prevPageBtn = el('gridPrevPage');
  const nextPageBtn = el('gridNextPage');
  const lastPageBtn = el('gridLastPage');
  const currentPageEl = el('gridCurrentPage');
  const totalPagesEl = el('gridTotalPages');
  const showingRangeEl = el('gridShowingRange');
  const pageInfoEl = el('gridPageInfo');

  // Перевірка чи всі елементи існують
  if (!symbolEl || !refreshBtn || !sideBuyBtn || !sideSellBtn || !startEl || !countEl || 
      !stepEl || !qtyEl || !tpEl || !replaySw || !previewBtn || !createBtn || !modal) {
    console.error('Some DOM elements are missing');
    return;
  }

  // state
  let mark = 0;
  let side = 'BUY';
  let replay = false;

  // Пагінація state
  let currentPage = 1;
  let pageSize = 10;
  let allOrders = [];

  // Функція для копіювання тексту
  async function copyToClipboard(text) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (err) {
      const textArea = document.createElement('textarea');
      textArea.value = text;
      document.body.appendChild(textArea);
      textArea.select();
      try {
        document.execCommand('copy');
        document.body.removeChild(textArea);
        return true;
      } catch (fallbackErr) {
        document.body.removeChild(textArea);
        return false;
      }
    }
  }

  // restore last inputs
  function restore(){
    const s = localStorage.getItem('grid.symbol'); if(s) symbolEl.value = s;
    const c = localStorage.getItem('grid.count');  if(c) countEl.value = c;
    const st = localStorage.getItem('grid.step');  if(st) stepEl.value = st;
    const q = localStorage.getItem('grid.qty');    if(q) qtyEl.value   = q;
    const t = localStorage.getItem('grid.tp');     if(t) tpEl.value    = t;
    const sd= localStorage.getItem('grid.side');   if(sd) side = sd;
    const rp= localStorage.getItem('grid.replay'); if(rp) { replay = rp==='1'; replaySw.setAttribute('aria-checked', replay?'true':'false'); }
    const ps = localStorage.getItem('grid.pageSize'); if(ps) pageSizeSelect.value = ps;
    pageSize = parseInt(pageSizeSelect.value);
    applySideButtons();
    updatePreviewHints();
  }

  // persist
  function persist(){
    localStorage.setItem('grid.symbol', symbolEl.value.trim());
    localStorage.setItem('grid.count',  countEl.value.trim());
    localStorage.setItem('grid.step',   stepEl.value.trim());
    localStorage.setItem('grid.qty',    qtyEl.value.trim());
    localStorage.setItem('grid.tp',     tpEl.value.trim());
    localStorage.setItem('grid.side',   side);
    localStorage.setItem('grid.replay', replay ? '1':'0');
    localStorage.setItem('grid.pageSize', pageSizeSelect.value);
  }

  // side buttons ui
  function applySideButtons(){
    if (side==='BUY'){
      sideBuyBtn.classList.add('active-buy');
      sideSellBtn.classList.remove('active-sell');
      sideBuyBtn.classList.remove('bg-slate-700','hover:bg-slate-600');
      sideSellBtn.classList.add('bg-slate-700','hover:bg-slate-600');
    } else {
      sideSellBtn.classList.add('active-sell');
      sideBuyBtn.classList.remove('active-buy');
      sideSellBtn.classList.remove('bg-slate-700','hover:bg-slate-600');
      sideBuyBtn.classList.add('bg-slate-700','hover:bg-slate-600');
    }
  }

  // mark fetch
  async function fetchMark(){
    const sym = symbolEl.value.trim() || 'BICOUSDT';
    try{
      const r = await fetch(`/api/market-public/${sym}`);
      const d = await r.json();
      const m = parseFloat(d.markPrice ?? d.lastPrice ?? '0');
      if (!isFinite(m) || m<=0) throw new Error('bad mark');
      mark = m;
      lastEl.textContent = 'Last price ≈ ' + m.toFixed(DEC);
      updatePreviewHints();
    }catch(err){
      lastEl.textContent = 'Last price ≈ —';
    }
  }

  // grid math з кроком у пунктах
  function buildGrid(){
    const start = num(startEl.value);
    const n     = Math.max(1, Math.min(100, Math.floor(num(countEl.value||0))));
    const stepPoints = Math.max(1, Math.floor(num(stepEl.value||0)));
    
    if (!isFinite(start) || start<=0 || !isFinite(n) || n<1 || !isFinite(stepPoints) || stepPoints<1) return [];

    const stepSize = stepPoints * POINT;
    const prices = [];
    
    for (let i=0;i<n;i++){
      let price;
      if (side === 'BUY') {
        price = start - (i * stepSize);
      } else {
        price = start + (i * stepSize);
      }
      if (price <= 0) continue;
      prices.push(price);
    }
    
    return prices.map(p => Number(clamp5(p)));
  }

  function tpPriceFrom(price, tpPoints){
    if (!tpPoints) return null;
    const delta = tpPoints * POINT * (side==='BUY' ? +1 : -1);
    const result = price + delta;
    return result > 0 ? Number(clamp5(result)) : null;
  }

  // live hints
  function updatePreviewHints(){
    const arr = buildGrid();
    const n = arr.length;
    if (n===0){ 
      el('gridEndHint').textContent = 'Final price ≈ —'; 
      el('gridStepHint').textContent = 'Step size: —';
      return; 
    }
    
    const final = arr[n-1];
    el('gridEndHint').textContent = 'Final price ≈ ' + Number(final).toFixed(DEC);

    const stepPoints = Math.max(1, Math.floor(num(stepEl.value||0)));
    const stepSize = stepPoints * POINT;
    el('gridStepHint').textContent = `Step size: ${stepSize.toFixed(DEC)}`;

    const q = Math.max(1, Math.floor(num(qtyEl.value||0)));
    const m = mark || num(startEl.value);
    if (m>0){
      const usd = q * m;
      qtyHint.textContent = `${q} coins ≈ $${usd.toFixed(2)} ${usd<5 ? '(min $5)' : ''}`;
      qtyHint.style.color = usd<5 ? '#f87171' : '#94a3b8';
    }

    const tpPts = Math.max(0, Math.floor(num(tpEl.value||0)));
    const p0 = num(startEl.value);
    if (p0>0 && tpPts>0){
      const tp0 = tpPriceFrom(p0, tpPts);
      el('gridTpHint').textContent = 'TP Price (from start): ' + (tp0? tp0.toFixed(DEC): '—');
    } else {
      el('gridTpHint').textContent = 'TP Price: —';
    }
  }

  // modal
  function openModal(){ 
    if (modal) modal.classList.add('active'); 
  }
  function closeModal(){ 
    if (modal) modal.classList.remove('active'); 
  }

  // Пагінація
  function updatePagination() {
    const totalOrders = allOrders.length;
    const totalPages = Math.ceil(totalOrders / pageSize);
    
    // Обмежуємо поточну сторінку в межах доступних
    if (currentPage > totalPages) {
      currentPage = Math.max(1, totalPages);
    }
    
    // Оновлюємо елементи UI
    currentPageEl.textContent = currentPage;
    totalPagesEl.textContent = totalPages;
    previewCount.textContent = totalOrders;
    
    // Розраховуємо діапазон для показу
    const startIndex = (currentPage - 1) * pageSize;
    const endIndex = Math.min(startIndex + pageSize, totalOrders);
    showingRangeEl.textContent = `${startIndex + 1}-${endIndex}`;
    pageInfoEl.textContent = `Showing ${startIndex + 1}-${endIndex} of ${totalOrders} orders`;
    
    // Активуємо/деактивуємо кнопки
    firstPageBtn.disabled = currentPage === 1;
    prevPageBtn.disabled = currentPage === 1;
    nextPageBtn.disabled = currentPage === totalPages;
    lastPageBtn.disabled = currentPage === totalPages;
    
    // Відображаємо поточну сторінку
    renderCurrentPage();
  }
  
  function renderCurrentPage() {
    const startIndex = (currentPage - 1) * pageSize;
    const endIndex = Math.min(startIndex + pageSize, allOrders.length);
    const pageOrders = allOrders.slice(startIndex, endIndex);
    
    if (previewBody) {
      previewBody.innerHTML = '';
      
      const tpPts = Math.max(0, Math.floor(num(tpEl.value||0)));
      const startPrice = num(startEl.value);
      
      pageOrders.forEach((p, index) => {
        const globalIndex = startIndex + index;
        const tp = tpPts ? tpPriceFrom(p, tpPts) : null;
        const difference = p - startPrice;
        const differenceText = difference !== 0 ? 
          (difference > 0 ? `+${difference.toFixed(DEC)}` : `${difference.toFixed(DEC)}`) : 
          '0.00000';
        
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="p-3 text-slate-300 font-medium">${globalIndex + 1}</td>
          <td class="p-3 font-mono text-slate-100">${Number(p).toFixed(DEC)}</td>
          <td class="p-3 font-mono text-slate-100">${tp ? tp.toFixed(DEC) : '—'}</td>
          <td class="p-3 font-mono ${difference > 0 ? 'text-green-400' : difference < 0 ? 'text-red-400' : 'text-slate-400'}">
            ${differenceText}
          </td>
        `;
        previewBody.appendChild(tr);
      });
    }
  }

  // fill preview table
  function renderPreview(){
    allOrders = buildGrid();
    currentPage = 1;
    updatePagination();
  }

  // validations
  function validateAll(prices){
    if (prices.length === 0) return 'No valid orders to create';
    
    for (const p of prices){
      const s = Number(p).toFixed(DEC);
      if (s.indexOf('.')>=0 && s.split('.')[1].length>DEC) return 'Price must have at most 5 decimals';
    }
    
    if (mark>0){
      if (side==='BUY'){
        const maxP = Math.max(...prices);
        if (maxP > mark) return 'BUY: some prices are above Last price';
      } else {
        const minP = Math.min(...prices);
        if (minP < mark) return 'SELL: some prices are below Last price';
      }
    }
    
    const q = Math.max(1, Math.floor(num(qtyEl.value||0)));
    const m = mark || num(startEl.value);
    if (m>0){
      const usd = q * m;
      if (usd < 5) return 'Per-order value must be at least $5';
    }
    
    const stepPoints = Math.max(1, Math.floor(num(stepEl.value||0)));
    if (stepPoints < 1) return 'Step must be at least 1 point';
    
    return null;
  }

  function toast(text, kind){
    if (msgEl) {
      msgEl.textContent = text;
      msgEl.className = 'text-center text-sm py-2 rounded ' + (
        kind==='ok'  ? 'bg-green-900 text-green-200' :
        kind==='err' ? 'bg-red-900 text-red-200' :
                       'bg-blue-900 text-blue-200'
      );
    }
  }

  // bind events
  sideBuyBtn.addEventListener('click', ()=>{ side='BUY'; applySideButtons(); updatePreviewHints(); persist(); });
  sideSellBtn.addEventListener('click',()=>{ side='SELL'; applySideButtons(); updatePreviewHints(); persist(); });

  // Копіювання ціни при кліку на Last price
  lastEl.addEventListener('click', async () => {
    if (mark > 0) {
      const priceText = mark.toFixed(DEC);
      const success = await copyToClipboard(priceText);
      
      if (success) {
        lastEl.classList.add('copy-feedback');
        setTimeout(() => {
          lastEl.classList.remove('copy-feedback');
        }, 300);
        toast('✅ Price copied to clipboard', 'ok');
      } else {
        toast('❌ Failed to copy price', 'err');
      }
    }
  });

  // iOS switch
  replaySw.addEventListener('click', ()=>{
    replay = !(replaySw.getAttribute('aria-checked')==='true');
    replaySw.setAttribute('aria-checked', replay?'true':'false');
    persist();
  });
  replaySw.addEventListener('keydown', (e)=>{
    if (e.key===' ' || e.key==='Enter'){ e.preventDefault(); replaySw.click(); }
  });

  refreshBtn.addEventListener('click', fetchMark);

  // bind changes
  [symbolEl, startEl, countEl, stepEl, qtyEl, tpEl].forEach(i=>{
    if (i) i.addEventListener('input', ()=>{ persist(); updatePreviewHints(); });
  });

  // Кнопки для збільшення кроку
  document.querySelectorAll('[data-bump-step]').forEach(b=>{
    b.addEventListener('click', ()=>{
      const add = Number(b.dataset.bumpStep||0);
      const cur = Math.max(1, Math.floor(num(stepEl.value||0)));
      stepEl.value = String(cur + add);
      persist(); updatePreviewHints();
    });
  });

  // Кнопки для збільшення TP
  document.querySelectorAll('[data-bump-tp]').forEach(b=>{
    b.addEventListener('click', ()=>{
      const add = Number(b.dataset.bumpTp||0);
      const cur = Math.max(0, Math.floor(num(tpEl.value||0)));
      tpEl.value = String(cur + add);
      persist(); updatePreviewHints();
    });
  });

  // Пагінація events
  pageSizeSelect.addEventListener('change', () => {
    pageSize = parseInt(pageSizeSelect.value);
    persist();
    updatePagination();
  });
  
  firstPageBtn.addEventListener('click', () => {
    currentPage = 1;
    updatePagination();
  });
  
  prevPageBtn.addEventListener('click', () => {
    if (currentPage > 1) {
      currentPage--;
      updatePagination();
    }
  });
  
  nextPageBtn.addEventListener('click', () => {
    const totalPages = Math.ceil(allOrders.length / pageSize);
    if (currentPage < totalPages) {
      currentPage++;
      updatePagination();
    }
  });
  
  lastPageBtn.addEventListener('click', () => {
    const totalPages = Math.ceil(allOrders.length / pageSize);
    currentPage = totalPages;
    updatePagination();
  });

  modalClose.addEventListener('click', closeModal);
  modalClose2.addEventListener('click', closeModal);
  modal.addEventListener('click', (e)=>{ if (e.target===modal) closeModal(); });

  previewBtn.addEventListener('click', ()=>{
    renderPreview();
    openModal();
  });

  createBtn.addEventListener('click', async ()=>{
    if (msgEl) {
      msgEl.textContent=''; 
      msgEl.className='';
    }
    const sym = symbolEl.value.trim() || 'BICOUSDT';
    const start = num(startEl.value);
    const n = Math.max(1, Math.min(100, Math.floor(num(countEl.value||0))));
    const stepPoints = Math.max(1, Math.floor(num(stepEl.value||0)));
    const q = Math.max(1, Math.floor(num(qtyEl.value||0)));
    const tpPts = Math.max(0, Math.floor(num(tpEl.value||0)));

    if (!isFinite(start) || start<=0) { toast('❌ Start price required', 'err'); return; }
    if (!n) { toast('❌ Orders count required', 'err'); return; }
    if (!stepPoints || stepPoints < 1) { toast('❌ Step must be at least 1 point', 'err'); return; }

    const prices = buildGrid();
    const err = validateAll(prices);
    if (err){ toast('❌ ' + err, 'err'); return; }

    toast('⏳ Creating...', 'info');

    try{
      const promises = prices.map(async (p) => {
        const payload = {
          symbol: sym,
          side,
          type: 'LIMIT',
          price: Number(Number(p).toFixed(DEC)),
          qty: q,
          tp_points: tpPts || null,
          sl_price: null,
          auto_replay: replay ? 1 : 0
        };
        const res = await fetch('/api/orders', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body: JSON.stringify(payload)
        });
        if (!res.ok){
          const t = await res.text();
          throw new Error(t || 'HTTP ' + res.status);
        }
        const j = await res.json();
        return j?.id ?? null;
      });

      const ids = await Promise.all(promises);
      toast(`✅ Grid created: ${ids.filter(Boolean).length} orders`, 'ok');
      setTimeout(()=>location.reload(), 1400);

    }catch(e){
      toast('❌ ' + (e?.message || 'Network error'), 'err');
    }
  });

  // init
  restore();
  fetchMark();
  setInterval(fetchMark, 30000);
  updatePreviewHints();
});
</script>