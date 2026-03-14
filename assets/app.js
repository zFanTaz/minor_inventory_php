/* global APP_BOOTSTRAP */
const BOOT = window.APP_BOOTSTRAP;
const user = BOOT.user;
let currentLanguage = BOOT.language || 'th';
const translations = BOOT.translations;
let currentPage = 'daily';
let categories = [];
let entryItems = [];
let pendingEntry = null;
let editingSyncId = null;

const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleBtn');
const mobileOverlay = document.getElementById('mobileOverlay');
const topbarTitle = document.getElementById('topbarTitle');
const topActionBtn = document.getElementById('topActionBtn');
const navLinks = document.querySelectorAll('.nav-link');
const dailyPage = document.getElementById('dailyPage');
const weeklyMonthlyPage = document.getElementById('weeklyMonthlyPage');
const settingsPage = document.getElementById('settingsPage');
const syncPage = document.getElementById('syncPage');
const entryPage = document.getElementById('entryPage');
const pageTitle = document.getElementById('pageTitle');
const pageSubtitle = document.getElementById('pageSubtitle');
const dailyDate = document.getElementById('dailyDate');
const submitBtn = document.getElementById('submitBtn');
const complexPageTitle = document.getElementById('complexPageTitle');
const complexPageSubtitle = document.getElementById('complexPageSubtitle');
const weeklyFields = document.getElementById('weeklyFields');
const monthlyFields = document.getElementById('monthlyFields');
const weekLabel = document.getElementById('weekLabel');
const periodLabelWeekly = document.getElementById('periodLabelWeekly');
const yearLabelWeekly = document.getElementById('yearLabelWeekly');
const periodLabelMonthly = document.getElementById('periodLabelMonthly');
const yearLabelMonthly = document.getElementById('yearLabelMonthly');
const weekInput = document.getElementById('weekInput');
const weeklyPeriodInput = document.getElementById('weeklyPeriodInput');
const weeklyYearInput = document.getElementById('weeklyYearInput');
const monthlyPeriodInput = document.getElementById('monthlyPeriodInput');
const monthlyYearInput = document.getElementById('monthlyYearInput');
const complexSubmitBtn = document.getElementById('complexSubmitBtn');
const settingsTitle = document.getElementById('settingsTitle');
const langTH = document.getElementById('langTH');
const langEN = document.getElementById('langEN');
const saveSettingsBtn = document.getElementById('saveSettingsBtn');
const syncSmallTitle = document.getElementById('syncSmallTitle');
const readyToSyncText = document.getElementById('readyToSyncText');
const draftText = document.getElementById('draftText');
const countingTypeHead = document.getElementById('countingTypeHead');
const countingDateHead = document.getElementById('countingDateHead');
const syncHead = document.getElementById('syncHead');
const actionHead = document.getElementById('actionHead');
const syncTableBody = document.getElementById('syncTableBody');
const entryTitle = document.getElementById('entryTitle');
const entryBranchName = document.getElementById('entryBranchName');
const entryCategoryLabel = document.getElementById('entryCategoryLabel');
const entryCategorySelect = document.getElementById('entryCategorySelect');
const entryCountType = document.getElementById('entryCountType');
const entryDate = document.getElementById('entryDate');
const entryItemHead = document.getElementById('entryItemHead');
const entryCostHead = document.getElementById('entryCostHead');
const entryUnitHead = document.getElementById('entryUnitHead');
const entryCountHead = document.getElementById('entryCountHead');
const entryTableBody = document.getElementById('entryTableBody');
const entryDocLabel = document.getElementById('entryDocLabel');
const entryDocNo = document.getElementById('entryDocNo');
const entryStatusLabel = document.getElementById('entryStatusLabel');
const entryStatus = document.getElementById('entryStatus');
const entryRemarkLabel = document.getElementById('entryRemarkLabel');
const entryRemark = document.getElementById('entryRemark');
const entryCancelBtn = document.getElementById('entryCancelBtn');
const entrySaveBtn = document.getElementById('entrySaveBtn');
const entryCountTypeLabel = document.getElementById('entryCountTypeLabel');
const entryDateLabel = document.getElementById('entryDateLabel');

function t() { return translations[currentLanguage]; }
function isMobile() { return window.innerWidth <= 640; }
function closeSidebar(){ if (isMobile()) { sidebar.classList.remove('open'); mobileOverlay.classList.remove('show'); } }
function openSidebar(){ if (isMobile()) { sidebar.classList.add('open'); mobileOverlay.classList.add('show'); } }
async function api(url, options = {}) {
  const response = await fetch(url, options);
  const payload = await response.json();
  if (!response.ok || payload.ok === false) throw new Error(payload.message || 'Request failed');
  return payload;
}

function applyLanguageToUI() {
  const tx = t();
  document.querySelector('[data-i18n="thai"]').textContent = tx.thai;
  document.querySelector('[data-i18n="english"]').textContent = tx.english;
  settingsTitle.textContent = tx.settingsTitle;
  navLinks[0].querySelector('span').textContent = tx.menuDaily;
  navLinks[1].querySelector('span').textContent = tx.menuWeekly;
  navLinks[2].querySelector('span').textContent = tx.menuMonthly;
  navLinks[3].querySelector('span').textContent = tx.menuSync;
  navLinks[4].querySelector('span').textContent = tx.menuSettings;
  document.querySelector('.logout span').textContent = tx.logout;
  syncSmallTitle.textContent = tx.syncSmallTitle;
  readyToSyncText.textContent = tx.readyToSync;
  draftText.textContent = tx.draft;
  countingTypeHead.textContent = tx.countingType;
  countingDateHead.textContent = tx.countingDate;
  syncHead.textContent = tx.syncHead;
  actionHead.textContent = tx.actionsHead;
  entryCategoryLabel.textContent = tx.entryCategoryLabel;
  entryCountTypeLabel.textContent = tx.entryCountTypeLabel;
  entryDateLabel.textContent = tx.entryDateLabel;
  entryItemHead.textContent = tx.entryItemHead;
  entryCostHead.textContent = tx.entryCostHead;
  entryUnitHead.textContent = tx.entryUnitHead;
  entryCountHead.textContent = tx.entryCountHead;
  entryDocLabel.textContent = tx.entryDocLabel;
  entryStatusLabel.textContent = tx.entryStatusLabel;
  entryRemarkLabel.textContent = tx.entryRemarkLabel;
  entryCancelBtn.textContent = tx.entryCancel;
  entrySaveBtn.textContent = tx.entrySave;
  entryDocNo.placeholder = tx.documentPlaceholder;
  entryRemark.placeholder = tx.remarkPlaceholder;

  entryStatus.innerHTML = `
    <option value="draft">${tx.statusDraft}</option>
    <option value="ready">${tx.statusReady}</option>
  `;

  langTH.classList.toggle('active', currentLanguage === 'th');
  langEN.classList.toggle('active', currentLanguage === 'en');
}

function setTopAction(page) {
  topActionBtn.classList.add('hidden');
  topActionBtn.innerHTML = '';
  topActionBtn.onclick = null;
  if (page === 'sync') {
    topActionBtn.classList.remove('hidden');
    topActionBtn.textContent = '➤';
    topActionBtn.onclick = () => alert(t().alertSync);
  }
}

function setActivePage(page) {
  currentPage = page;
  setTopAction(page);
  dailyPage.classList.add('hidden');
  weeklyMonthlyPage.classList.add('hidden');
  settingsPage.classList.add('hidden');
  syncPage.classList.add('hidden');
  entryPage.classList.add('hidden');
  navLinks.forEach(link => link.classList.toggle('active', link.dataset.page === page));

  if (page === 'daily') {
    topbarTitle.textContent = t().dailyTitle;
    pageTitle.textContent = t().dailyTitle;
    pageSubtitle.textContent = t().dailySubtitle;
    submitBtn.textContent = t().ok;
    dailyPage.classList.remove('hidden');
  } else if (page === 'weekly') {
    topbarTitle.textContent = t().weeklyTitle;
    complexPageTitle.textContent = t().weeklyTitle;
    complexPageSubtitle.textContent = t().weeklySubtitle;
    weekLabel.textContent = t().weekLabel;
    periodLabelWeekly.textContent = t().periodLabel;
    yearLabelWeekly.textContent = t().yearLabel;
    complexSubmitBtn.textContent = t().enterButton;
    weeklyFields.classList.remove('hidden');
    monthlyFields.classList.add('hidden');
    weeklyMonthlyPage.classList.remove('hidden');
  } else if (page === 'monthly') {
    topbarTitle.textContent = t().monthlyTitle;
    complexPageTitle.textContent = t().monthlyTitle;
    complexPageSubtitle.textContent = t().monthlySubtitle;
    periodLabelMonthly.textContent = t().periodLabel;
    yearLabelMonthly.textContent = t().yearLabel;
    complexSubmitBtn.textContent = t().enterButton;
    weeklyFields.classList.add('hidden');
    monthlyFields.classList.remove('hidden');
    weeklyMonthlyPage.classList.remove('hidden');
  } else if (page === 'settings') {
    topbarTitle.textContent = t().settingsTopbar;
    settingsPage.classList.remove('hidden');
  } else if (page === 'sync') {
    topbarTitle.textContent = t().syncTitle;
    loadEntries();
    syncPage.classList.remove('hidden');
  } else if (page === 'entry') {
    topbarTitle.textContent = pendingEntry ? pendingEntry.title : t().entryTitleSuffix;
    renderEntryPage();
    entryPage.classList.remove('hidden');
  }
  closeSidebar();
}

async function loadCategories() {
  const payload = await api('api/categories.php');
  categories = payload.categories;
}

async function loadCategoryItems(categoryId) {
  const payload = await api('api/category_items.php?category_id=' + encodeURIComponent(categoryId));
  entryItems = payload.items;
  renderEntryItems();
}

function populateCategorySelect(selectedId) {
  entryCategorySelect.innerHTML = '';
  categories.forEach(cat => {
    const option = document.createElement('option');
    option.value = cat.id;
    option.textContent = cat.code + ' - ' + (currentLanguage === 'th' ? cat.label_th : cat.label_en);
    if (String(cat.id) === String(selectedId)) option.selected = true;
    entryCategorySelect.appendChild(option);
  });
}

function renderEntryItems(existingLines = []) {
  entryTableBody.innerHTML = '';
  if (!entryItems.length) {
    entryTableBody.innerHTML = `<div class="entry-table-empty">${t().entryEmptyTable}</div>`;
    return;
  }
  entryItems.forEach((item) => {
    const savedLine = existingLines.find(line => String(line.item_id) === String(item.id));
    const row = document.createElement('div');
    row.className = 'entry-table-row';
    row.innerHTML = `
      <div>${item.description}</div>
      <div>${item.std_cost}</div>
      <div>${item.unit_name}</div>
      <div><input type="number" min="0" step="0.01" data-item-id="${item.id}" value="${savedLine ? savedLine.count_value ?? '' : ''}"></div>
    `;
    entryTableBody.appendChild(row);
  });
}

async function renderEntryPage() {
  if (!pendingEntry) return;
  entryTitle.textContent = pendingEntry.title;
  entryCountType.value = pendingEntry.typeLabel;
  entryDate.value = pendingEntry.dateText;
  populateCategorySelect(pendingEntry.categoryId);
  await loadCategoryItems(pendingEntry.categoryId);
  if (pendingEntry.lines) renderEntryItems(pendingEntry.lines);
  entryDocNo.value = pendingEntry.documentNo || '';
  entryStatus.value = pendingEntry.status || 'draft';
  entryRemark.value = pendingEntry.remark || '';
}

async function loadEntries() {
  const payload = await api('api/entries_list.php');
  syncTableBody.innerHTML = '';
  if (!payload.entries.length) {
    syncTableBody.innerHTML = `<div class="empty-sync">${t().emptySync}</div>`;
    return;
  }
  payload.entries.forEach((item) => {
    const row = document.createElement('div');
    row.className = 'sync-row';
    row.innerHTML = `
      <div>${item.count_type} / ${item.category_code}${item.document_no ? ' - ' + item.document_no : ''}</div>
      <div>${item.count_date}</div>
      <div><span class="sync-badge ${item.status === 'ready' ? 'ready' : ''}">${item.status === 'ready' ? t().statusReady : t().statusDraft}</span></div>
      <div class="sync-actions">
        <button class="sync-action-btn edit" data-action="edit" data-id="${item.id}">${t().editBtn}</button>
        <button class="sync-action-btn delete" data-action="delete" data-id="${item.id}">${t().deleteBtn}</button>
      </div>
    `;
    syncTableBody.appendChild(row);
  });
}

function openEntryPage(type, dateText) {
  const defaultCategoryId = categories[0]?.id || 0;
  pendingEntry = {
    id: null,
    page: type,
    title: type.toUpperCase() + ' ' + t().entryTitleSuffix,
    typeLabel: type.toUpperCase(),
    dateText,
    categoryId: defaultCategoryId,
    documentNo: '',
    status: 'draft',
    remark: '',
    lines: [],
  };
  editingSyncId = null;
  setActivePage('entry');
}

async function openEditEntry(id) {
  const payload = await api('api/entry_get.php?id=' + encodeURIComponent(id));
  const entry = payload.entry;
  editingSyncId = entry.id;
  pendingEntry = {
    id: entry.id,
    page: entry.count_type.toLowerCase(),
    title: entry.count_type + ' ' + t().entryTitleSuffix,
    typeLabel: entry.count_type,
    dateText: entry.count_date,
    categoryId: entry.category_id,
    documentNo: entry.document_no || '',
    status: entry.status,
    remark: entry.remark || '',
    lines: entry.lines || [],
  };
  setActivePage('entry');
}

async function saveEntry() {
  if (!pendingEntry) return;
  const lines = Array.from(entryTableBody.querySelectorAll('input[data-item-id]')).map(input => ({
    item_id: Number(input.dataset.itemId),
    count_value: input.value,
  }));
  await api('api/entry_save.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      id: editingSyncId,
      category_id: Number(entryCategorySelect.value),
      count_type: pendingEntry.typeLabel,
      count_date: entryDate.value,
      document_no: entryDocNo.value.trim(),
      status: entryStatus.value,
      remark: entryRemark.value.trim(),
      lines,
    })
  });
  alert(t().entrySaved);
  pendingEntry = null;
  editingSyncId = null;
  setActivePage('sync');
}

async function deleteEntry(id) {
  if (!confirm(t().confirmDelete)) return;
  await api('api/entry_delete.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({id})
  });
  await loadEntries();
}

async function saveLanguage(lang) {
  await api('api/settings.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'},
    body: new URLSearchParams({language: lang}).toString(),
  });
  currentLanguage = lang;
  applyLanguageToUI();
  setActivePage(currentPage);
}

toggleBtn.addEventListener('click', () => {
  if (isMobile()) {
    sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
  } else {
    sidebar.classList.toggle('collapsed');
  }
});
mobileOverlay.addEventListener('click', closeSidebar);
window.addEventListener('resize', closeSidebar);
navLinks.forEach(link => link.addEventListener('click', e => { e.preventDefault(); setActivePage(link.dataset.page); }));
document.getElementById('dateIcon').addEventListener('click', () => dailyDate.showPicker ? dailyDate.showPicker() : dailyDate.focus());
submitBtn.addEventListener('click', () => openEntryPage('daily', dailyDate.value || ''));
complexSubmitBtn.addEventListener('click', () => {
  if (currentPage === 'weekly') {
    openEntryPage('weekly', `Week ${weekInput.value} / ${t().periodLabel} ${weeklyPeriodInput.value} / ${t().yearLabel} ${weeklyYearInput.value}`);
  } else {
    openEntryPage('monthly', `${t().periodLabel} ${monthlyPeriodInput.value} / ${t().yearLabel} ${monthlyYearInput.value}`);
  }
});
entryCategorySelect.addEventListener('change', async () => { if (pendingEntry) { pendingEntry.categoryId = Number(entryCategorySelect.value); await loadCategoryItems(pendingEntry.categoryId); } });
entryCancelBtn.addEventListener('click', () => setActivePage(pendingEntry?.page || 'daily'));
entrySaveBtn.addEventListener('click', saveEntry);
syncTableBody.addEventListener('click', async e => {
  const btn = e.target.closest('button[data-action]');
  if (!btn) return;
  const id = Number(btn.dataset.id);
  if (btn.dataset.action === 'edit') await openEditEntry(id);
  if (btn.dataset.action === 'delete') await deleteEntry(id);
});
langTH.addEventListener('click', () => saveLanguage('th'));
langEN.addEventListener('click', () => saveLanguage('en'));
saveSettingsBtn.addEventListener('click', () => alert(t().alertSave));

document.addEventListener('DOMContentLoaded', async () => {
  applyLanguageToUI();
  await loadCategories();
  setActivePage('daily');
});
