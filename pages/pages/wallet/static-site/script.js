// ===== STATE =====
let balance = 12450;
const COIN_RATE = 100;
let transactions = [
  { id: '1', type: 'deposit', coins: 5000, amount: 49.99, date: '2026-02-27', status: 'completed' },
  { id: '2', type: 'withdraw', coins: 2000, amount: 18.00, date: '2026-02-26', status: 'completed' },
  { id: '3', type: 'deposit', coins: 1000, amount: 9.99, date: '2026-02-25', status: 'completed' },
];

let sidebarOpen = false;
let catOpen = false;
let profileOpen = false;
let buyPaypalLinked = false;
let buyPaypalEmail = '';
let withdrawPaypalLinked = false;
let withdrawPaypalEmail = '';

// ===== SIDEBAR =====
function toggleSidebar() {
  sidebarOpen = !sidebarOpen;
  document.getElementById('sidebar').classList.toggle('open', sidebarOpen);
  document.getElementById('sidebar-overlay').classList.toggle('open', sidebarOpen);
  // Desktop: toggle main margin
  document.getElementById('main-area').classList.toggle('full', !sidebarOpen);
}

function toggleCategories() {
  catOpen = !catOpen;
  document.getElementById('cat-sub').classList.toggle('open', catOpen);
  document.getElementById('cat-arrow').classList.toggle('open', catOpen);
}

// ===== PROFILE =====
function toggleProfile() {
  profileOpen = !profileOpen;
  document.getElementById('profile-dropdown').classList.toggle('open', profileOpen);
}

document.addEventListener('mousedown', function(e) {
  const dd = document.getElementById('profile-dropdown');
  const btn = document.getElementById('profile-btn');
  if (dd && !dd.contains(e.target) && !btn.contains(e.target)) {
    profileOpen = false;
    dd.classList.remove('open');
  }
});

// ===== TABS =====
function switchTab(tab) {
  document.getElementById('tab-buy').classList.toggle('active-buy', tab === 'buy');
  document.getElementById('tab-withdraw').classList.toggle('active-withdraw', tab === 'withdraw');
  document.getElementById('tab-buy').classList.toggle('', tab !== 'buy');
  document.getElementById('tab-withdraw').classList.toggle('', tab !== 'withdraw');
  document.getElementById('content-buy').classList.toggle('active', tab === 'buy');
  document.getElementById('content-withdraw').classList.toggle('active', tab === 'withdraw');
}

// ===== BUY COINS =====
function buyCoin(coins, price) {
  balance += coins;
  addTransaction('deposit', coins, price);
  updateBalance();
  showToast('Purchased ' + coins.toLocaleString() + ' coins for $' + price.toFixed(2) + '!', 'success');
}

// ===== BALANCE =====
function updateBalance() {
  document.getElementById('balance-coins').textContent = balance.toLocaleString();
  document.getElementById('balance-usd').textContent = '≈ $' + (balance / COIN_RATE).toFixed(2) + ' USD';
}

// ===== TRANSACTIONS =====
function addTransaction(type, coins, amount) {
  const tx = {
    id: Date.now().toString(),
    type: type,
    coins: coins,
    amount: amount,
    date: new Date().toISOString().split('T')[0],
    status: type === 'deposit' ? 'completed' : 'pending'
  };
  transactions.unshift(tx);
  renderTransactions();
}

function renderTransactions() {
  const list = document.getElementById('tx-list');
  if (transactions.length === 0) {
    list.innerHTML = '<p style="color: var(--muted-fg); font-size: 14px;">No transactions yet.</p>';
    return;
  }
  list.innerHTML = transactions.map(tx => `
    <div class="tx-item">
      <div class="tx-left">
        <div class="tx-icon ${tx.type}">
          ${tx.type === 'deposit' ? '↙' : '↗'}
        </div>
        <div class="tx-info">
          <p>${tx.type === 'deposit' ? 'Bought' : 'Withdrew'} ${tx.coins.toLocaleString()} coins</p>
          <span>${tx.date}</span>
        </div>
      </div>
      <div class="tx-right">
        <span class="tx-status ${tx.status}">${tx.status}</span>
        <span class="tx-amount ${tx.type}">${tx.type === 'deposit' ? '+' : '-'}$${tx.amount.toFixed(2)}</span>
      </div>
    </div>
  `).join('');
}

// ===== PAYPAL (BUY) =====
function linkBuyPaypal() {
  const input = document.getElementById('buy-paypal-input');
  const email = input.value.trim();
  if (!isValidEmail(email)) {
    showToast('Enter a valid PayPal email', 'error');
    return;
  }
  buyPaypalLinked = true;
  buyPaypalEmail = email;
  renderBuyPaypal();
  showToast('PayPal linked!', 'success');
}

function changeBuyPaypal() {
  buyPaypalLinked = false;
  renderBuyPaypal();
}

function renderBuyPaypal() {
  const container = document.getElementById('buy-paypal');
  if (buyPaypalLinked) {
    container.innerHTML = `
      <div class="paypal-header">
        <div class="paypal-header-left">✉️ <span>PayPal Account</span></div>
        <span class="paypal-linked">✓ Linked</span>
      </div>
      <div class="paypal-email-display">
        <span>${buyPaypalEmail}</span>
        <button onclick="changeBuyPaypal()">Change</button>
      </div>
    `;
  } else {
    container.innerHTML = `
      <div class="paypal-header">
        <div class="paypal-header-left">✉️ <span>PayPal Account</span></div>
      </div>
      <div class="paypal-form">
        <input type="email" id="buy-paypal-input" placeholder="your@paypal.com" value="${buyPaypalEmail}">
        <button class="link-btn" onclick="linkBuyPaypal()">Link</button>
      </div>
    `;
  }
}

// ===== PAYPAL (WITHDRAW) =====
function linkWithdrawPaypal() {
  const input = document.getElementById('withdraw-paypal-input');
  const email = input.value.trim();
  if (!isValidEmail(email)) {
    showToast('Enter a valid PayPal email', 'error');
    return;
  }
  withdrawPaypalLinked = true;
  withdrawPaypalEmail = email;
  renderWithdrawPaypal();
  showToast('PayPal linked!', 'success');
}

function changeWithdrawPaypal() {
  withdrawPaypalLinked = false;
  renderWithdrawPaypal();
}

function renderWithdrawPaypal() {
  const container = document.getElementById('withdraw-paypal');
  if (withdrawPaypalLinked) {
    container.innerHTML = `
      <div class="paypal-header">
        <div class="paypal-header-left">✉️ <span>PayPal Account</span></div>
        <span class="paypal-linked">✓ Linked</span>
      </div>
      <div class="paypal-email-display">
        <span>${withdrawPaypalEmail}</span>
        <button onclick="changeWithdrawPaypal()">Change</button>
      </div>
    `;
  } else {
    container.innerHTML = `
      <div class="paypal-header">
        <div class="paypal-header-left">✉️ <span>PayPal Account</span></div>
      </div>
      <div class="paypal-form">
        <input type="email" id="withdraw-paypal-input" placeholder="your@paypal.com" value="${withdrawPaypalEmail}">
        <button class="link-btn" onclick="linkWithdrawPaypal()">Link</button>
      </div>
    `;
  }
}

// ===== WITHDRAW =====
function setWithdrawAmount(val) {
  document.getElementById('withdraw-amount').value = val;
  updateWithdrawSummary();
}

function updateWithdrawSummary() {
  const coins = Number(document.getElementById('withdraw-amount').value) || 0;
  const cash = coins / COIN_RATE;
  const summary = document.getElementById('withdraw-summary');
  const error = document.getElementById('withdraw-error');
  const btn = document.getElementById('withdraw-btn');

  if (coins > 0) {
    summary.style.display = 'block';
    summary.innerHTML = `
      <div class="summary-row"><span class="label">You withdraw</span><span class="value">${coins.toLocaleString()} coins</span></div>
      <div class="summary-row"><span class="label">You receive</span><span class="value green">$${cash.toFixed(2)} USD</span></div>
      <div class="summary-row"><span class="label">Sent to</span><span class="value">${withdrawPaypalLinked ? withdrawPaypalEmail : 'No PayPal linked'}</span></div>
    `;
  } else {
    summary.style.display = 'none';
  }

  // Errors
  let errorMsg = '';
  if (coins > 0 && coins < 500) errorMsg = '⚠️ Minimum withdrawal is 500 coins';
  if (!withdrawPaypalLinked && coins >= 500) errorMsg = '⚠️ Link your PayPal account to withdraw';
  error.textContent = errorMsg;
  error.style.display = errorMsg ? 'flex' : 'none';

  const valid = coins >= 500 && coins <= balance && withdrawPaypalLinked;
  btn.disabled = !valid;
  btn.textContent = 'Withdraw $' + cash.toFixed(2);
}

function doWithdraw() {
  const coins = Number(document.getElementById('withdraw-amount').value) || 0;
  const cash = coins / COIN_RATE;
  if (coins < 500 || coins > balance || !withdrawPaypalLinked) return;

  balance -= coins;
  addTransaction('withdraw', coins, cash);
  updateBalance();
  document.getElementById('withdraw-amount').value = '';
  updateWithdrawSummary();
  showToast('Withdrawal of ' + coins.toLocaleString() + ' coins ($' + cash.toFixed(2) + ') sent to ' + withdrawPaypalEmail + '!', 'success');
}

// ===== UTILS =====
function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showToast(msg, type) {
  const toast = document.getElementById('toast');
  toast.textContent = msg;
  toast.className = 'toast ' + type + ' show';
  setTimeout(() => { toast.classList.remove('show'); }, 3000);
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', function() {
  updateBalance();
  renderTransactions();
  renderBuyPaypal();
  renderWithdrawPaypal();
  updateWithdrawSummary();

  // Desktop: sidebar open by default
  if (window.innerWidth > 768) {
    sidebarOpen = true;
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('main-area').classList.remove('full');
  }
});
