const services = [
  { name: 'Cuci Kering', price: 6000, duration: '2 hari' },
  { name: 'Cuci Setrika', price: 8000, duration: '2 hari' },
  { name: 'Express', price: 12000, duration: '1 hari' },
  { name: 'Bed Cover', price: 18000, duration: '3 hari' },
];

const sampleOrders = [
  { id: 'LD-1001', customerName: 'Rani Putri', phone: '081234567890', service: 'Cuci Setrika', weight: 3, status: 'Selesai', payment: 'Dibayar' },
  { id: 'LD-1002', customerName: 'Budi Santoso', phone: '082233445566', service: 'Express', weight: 2, status: 'Dicuci', payment: 'Belum dibayar' },
  { id: 'LD-1003', customerName: 'Maya Lestari', phone: '083344556677', service: 'Bed Cover', weight: 1.5, status: 'Diterima', payment: 'Belum dibayar' },
];

const currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const storageKey = 'laundry-orders';

const form = document.querySelector('#orderForm');
const serviceInput = document.querySelector('#service');
const weightInput = document.querySelector('#weight');
const searchInput = document.querySelector('#searchOrder');
let orders = loadOrders();

function loadOrders() {
  const stored = localStorage.getItem(storageKey);
  return stored ? JSON.parse(stored) : sampleOrders;
}

function saveOrders() {
  localStorage.setItem(storageKey, JSON.stringify(orders));
}

function getService(serviceName) {
  return services.find((service) => service.name === serviceName) || services[0];
}

function getTotal(order) {
  return Math.ceil(Number(order.weight) * getService(order.service).price);
}

function renderServices() {
  serviceInput.innerHTML = services.map((service) => `<option value="${service.name}">${service.name} - ${currency.format(service.price)}/kg</option>`).join('');
  document.querySelector('#serviceCards').innerHTML = services.map((service) => `
    <article class="service-card">
      <h3>${service.name}</h3>
      <strong>${currency.format(service.price)}/kg</strong>
      <span>Estimasi ${service.duration}</span>
    </article>
  `).join('');
}

function renderDashboard() {
  const paidRevenue = orders.filter((order) => order.payment === 'Dibayar').reduce((total, order) => total + getTotal(order), 0);
  const activeOrders = orders.filter((order) => !['Selesai', 'Diambil'].includes(order.status)).length;
  const completedOrders = orders.filter((order) => order.status === 'Selesai' || order.status === 'Diambil').length;
  const unpaidOrders = orders.filter((order) => order.payment !== 'Dibayar').length;
  document.querySelector('#heroRevenue').textContent = currency.format(paidRevenue);
  document.querySelector('#dashboard').innerHTML = [
    ['Total Pesanan', orders.length],
    ['Dalam Proses', activeOrders],
    ['Selesai/Diambil', completedOrders],
    ['Belum Dibayar', unpaidOrders],
  ].map(([label, value]) => `<article class="metric"><span>${label}</span><strong>${value}</strong></article>`).join('');
}

function renderOrders() {
  const keyword = searchInput.value.toLowerCase();
  const filteredOrders = orders.filter((order) => `${order.customerName} ${order.phone} ${order.service} ${order.status} ${order.payment}`.toLowerCase().includes(keyword));
  document.querySelector('#orderTable').innerHTML = filteredOrders.map((order) => `
    <tr>
      <td>${order.id}</td>
      <td><strong>${order.customerName}</strong><br><small>${order.phone}</small></td>
      <td>${order.service}</td>
      <td>${order.weight} kg</td>
      <td>${currency.format(getTotal(order))}</td>
      <td><span class="badge">${order.status}</span></td>
      <td>${order.payment}</td>
      <td><button class="link-button" type="button" data-delete="${order.id}">Hapus</button></td>
    </tr>
  `).join('') || '<tr><td colspan="8" class="empty">Belum ada data pesanan.</td></tr>';
}

function renderEstimate() {
  const selectedService = getService(serviceInput.value);
  const weight = Number(weightInput.value || 0);
  const total = selectedService.price * weight;
  document.querySelector('#estimateTotal').textContent = currency.format(total);
  document.querySelector('#estimateDetail').textContent = `${selectedService.name} x ${weight || 0} kg dengan estimasi pengerjaan ${selectedService.duration}.`;
}

function renderAll() {
  renderDashboard();
  renderOrders();
  renderEstimate();
}

form.addEventListener('submit', (event) => {
  event.preventDefault();
  const formData = new FormData(form);
  const order = {
    id: `LD-${Date.now().toString().slice(-5)}`,
    customerName: document.querySelector('#customerName').value.trim(),
    phone: document.querySelector('#phone').value.trim(),
    service: formData.get('service') || serviceInput.value,
    weight: Number(weightInput.value),
    status: document.querySelector('#status').value,
    payment: document.querySelector('#payment').value,
  };
  orders.unshift(order);
  saveOrders();
  form.reset();
  weightInput.value = 1;
  renderAll();
});

document.querySelector('#orderTable').addEventListener('click', (event) => {
  if (!event.target.dataset.delete) return;
  orders = orders.filter((order) => order.id !== event.target.dataset.delete);
  saveOrders();
  renderAll();
});

document.querySelector('#resetData').addEventListener('click', () => {
  orders = sampleOrders;
  saveOrders();
  renderAll();
});

[serviceInput, weightInput, searchInput].forEach((element) => element.addEventListener('input', renderAll));
renderServices();
renderAll();
