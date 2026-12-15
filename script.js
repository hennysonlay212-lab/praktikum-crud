let stack = [10, 20, 30];
let queue = [10, 20, 30];
let linked = [10, 20, 30];

function renderAll() { renderStack(); renderQueue(); renderLinked(); }

// STACK
function renderStack() {
  let el = document.getElementById('visStack');
  if (!el) return;
  el.innerHTML = stack.map(v => `<div class="node">${v}</div>`).join('') || 'Kosong';
  document.getElementById('logStack').textContent = 'Top: ' + (stack[stack.length - 1] ?? '-');
}
function pushStack() { let i = document.getElementById('inStack'); if (!i.value) return; stack.push(i.value); i.value = ''; renderAll(); }
function popStack() { if (ROLE !== 'admin') { alert('Hanya Admin bisa Pop'); return; } alert('Pop: ' + stack.pop()); renderAll(); }
function clearStack() { if (ROLE !== 'admin') { alert('Hanya Admin'); return; } stack = []; renderAll(); }

// QUEUE
function renderQueue() {
  let el = document.getElementById('visQueue');
  if (!el) return;
  el.innerHTML = queue.map(v => `<div class="node">${v}</div>`).join('') || 'Kosong';
  document.getElementById('logQueue').textContent = 'Front: ' + (queue[0] ?? '-');
}
function enQueue() { let i = document.getElementById('inQueue'); if (!i.value) return; queue.push(i.value); i.value = ''; renderAll(); }
function deQueue() { if (ROLE !== 'admin') { alert('Hanya Admin bisa Dequeue'); return; } alert('Dequeue: ' + queue.shift()); renderAll(); }
function clearQueue() { if (ROLE !== 'admin') { alert('Hanya Admin'); return; } queue = []; renderAll(); }

// LINKED LIST
function renderLinked() {
  let el = document.getElementById('visLinked');
  if (!el) return;
  el.innerHTML = linked.map(v => `<div class="node">${v} →</div>`).join('') + '<div class="node" style="background:#111">NULL</div>';
  document.getElementById('logLinked').textContent = 'Jumlah Node: ' + linked.length;
}
function llAddBack() { let i = document.getElementById('inLinked'); if (!i.value) return; linked.push(i.value); i.value = ''; renderAll(); }
function llAddFront() { let i = document.getElementById('inLinked'); if (!i.value) return; linked.unshift(i.value); i.value = ''; renderAll(); }
function llDelFront() { if (ROLE !== 'admin') { alert('Hanya Admin'); return; } linked.shift(); renderAll(); }
function llDelBack() { if (ROLE !== 'admin') { alert('Hanya Admin'); return; } linked.pop(); renderAll(); }

renderAll();