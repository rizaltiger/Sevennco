// =============================================
// STATE & INITIALIZATION
// =============================================
let tasks = [];
let currentView = 'board'; // 'board' | 'calendar'

// For Calendar
let currentDate = new Date();

document.addEventListener('DOMContentLoaded', () => {
  populateAssigneeDropdown();
  
  fetch('../api/agenda.php')
    .then(res => res.json())
    .then(data => {
      tasks = Array.isArray(data) ? data : [];
      renderBoard();
      renderCalendar();
    })
    .catch(err => {
      console.error('Error loading agenda:', err);
      renderBoard();
      renderCalendar();
    });

  // Polling for live updates
  setInterval(() => {
    fetch('../api/agenda.php')
      .then(res => res.json())
      .then(data => {
        if (Array.isArray(data)) {
          tasks = data;
          renderBoard();
          renderCalendar();
        }
      })
      .catch(err => console.error('Polling error:', err));
  }, 10000);
});

function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('mobile-open');
}

function toggleContentPlanFields() {
  const type = document.getElementById('taskType').value;
  const fields = document.getElementById('contentPlanFields');
  if (type === 'content_plan') {
    fields.style.display = 'block';
  } else {
    fields.style.display = 'none';
  }
}

function switchView(view) {
  currentView = view;
  
  // Update Nav
  document.querySelectorAll('.sidebar-nav .nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('nav-' + view).classList.add('active');
  
  // Update Sections
  document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
  document.getElementById('view-' + view).classList.add('active');
  
  if (window.innerWidth <= 768) {
    toggleSidebar();
  }
}

function getInitials(name) {
  if (!name) return '?';
  const parts = name.split(' ');
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
  return name.substring(0, 2).toUpperCase();
}

function formatDate(dateStr) {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  const today = new Date();
  today.setHours(0,0,0,0);
  
  const isOverdue = d < today && d.toDateString() !== today.toDateString();
  const dateText = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
  
  return `<span class="task-date ${isOverdue ? 'overdue' : ''}">📅 ${dateText} ${isOverdue ? '(Overdue)' : ''}</span>`;
}

// =============================================
// BOARD VIEW
// =============================================
function renderBoard() {
  const todoList = document.getElementById('list-todo');
  const inprogressList = document.getElementById('list-inprogress');
  const doneList = document.getElementById('list-done');
  
  todoList.innerHTML = '';
  inprogressList.innerHTML = '';
  doneList.innerHTML = '';
  
  let counts = { todo: 0, inprogress: 0, done: 0 };
  
  tasks.forEach(task => {
    counts[task.status]++;
    
    const card = document.createElement('div');
    card.className = 'task-card';
    card.draggable = true;
    card.id = 'task-' + task.id;
    card.ondragstart = (e) => drag(e, task.id);
    card.onclick = () => editTask(task.id);
    
    card.innerHTML = `
      <div class="task-title">
        ${task.type === 'content_plan' ? '🎥 ' : ''}${task.title}
        ${task.link ? `<a href="${task.link.startsWith('http') ? task.link : 'https://' + task.link}" target="_blank" class="task-link-icon" onclick="event.stopPropagation()">🔗 Link</a>` : ''}
        ${task.cpFileJadi ? `<a href="${task.cpFileJadi.startsWith('http') ? task.cpFileJadi : 'https://' + task.cpFileJadi}" target="_blank" class="task-link-icon" style="color:var(--success); background:rgba(16,185,129,0.1)" onclick="event.stopPropagation()">✅ Hasil</a>` : ''}
      </div>
      ${task.type === 'content_plan' && task.cpPlatform ? `<div style="font-size:0.7rem; font-weight:600; color:var(--primary); margin-bottom:4px;">${task.cpPlatform} ${task.cpJenis ? `• ${task.cpJenis}` : ''}</div>` : ''}
      ${task.desc ? `<div style="font-size:0.75rem; color:var(--text-muted); margin-bottom:8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${task.desc}</div>` : ''}
      <div class="task-meta">
        ${formatDate(task.dueDate)}
        ${task.assignee ? `
          <div class="task-assignee" title="${task.assignee}">
            <div class="avatar-small">${getInitials(task.assignee)}</div>
          </div>
        ` : '<span></span>'}
      </div>
    `;
    
    if (task.status === 'todo') todoList.appendChild(card);
    else if (task.status === 'inprogress') inprogressList.appendChild(card);
    else if (task.status === 'done') doneList.appendChild(card);
  });
  
  document.getElementById('count-todo').innerText = counts.todo;
  document.getElementById('count-inprogress').innerText = counts.inprogress;
  document.getElementById('count-done').innerText = counts.done;
}

// Drag & Drop
function drag(ev, taskId) {
  ev.dataTransfer.setData("taskId", taskId);
  setTimeout(() => {
    document.getElementById('task-' + taskId).classList.add('dragging');
  }, 0);
}

function allowDrop(ev) {
  ev.preventDefault();
}

function drop(ev, newStatus) {
  ev.preventDefault();
  const taskId = ev.dataTransfer.getData("taskId");
  const el = document.getElementById('task-' + taskId);
  if(el) el.classList.remove('dragging');
  
  const taskIndex = tasks.findIndex(t => t.id == taskId);
  if (taskIndex > -1) {
    const oldStatus = tasks[taskIndex].status;
    tasks[taskIndex].status = newStatus;
    saveSingleTask(tasks[taskIndex]);
    
    const currentUser = localStorage.getItem('user');
    if (newStatus === 'done' && oldStatus !== 'done' && tasks[taskIndex].creator && tasks[taskIndex].creator !== currentUser) {
      notifyUser(tasks[taskIndex].creator, `Tugas selesai: ${tasks[taskIndex].title} oleh ${currentUser}`, 'done', taskId);
    }
  }
}

// =============================================
// CALENDAR VIEW
// =============================================
function renderCalendar() {
  const grid = document.getElementById('calendar-grid');
  grid.innerHTML = '';
  
  const year = currentDate.getFullYear();
  const month = currentDate.getMonth(); // 0-11
  
  document.getElementById('calendar-month-year').innerText = new Date(year, month).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
  
  const firstDay = new Date(year, month, 1).getDay(); // 0(Sun) - 6(Sat)
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  
  // Empty slots for prev month
  for (let i = 0; i < firstDay; i++) {
    const cell = document.createElement('div');
    cell.className = 'cal-day empty';
    grid.appendChild(cell);
  }
  
  const today = new Date();
  
  // Days of current month
  for (let i = 1; i <= daysInMonth; i++) {
    const cell = document.createElement('div');
    cell.className = 'cal-day';
    
    if (year === today.getFullYear() && month === today.getMonth() && i === today.getDate()) {
      cell.classList.add('today');
    }
    
    cell.innerHTML = `<div class="cal-date">${i}</div>`;
    
    // Find tasks for this day
    const dayDateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(i).padStart(2,'0')}`;
    const dayTasks = tasks.filter(t => t.dueDate === dayDateStr);
    
    dayTasks.forEach(task => {
      const tDiv = document.createElement('div');
      tDiv.className = `cal-task ${task.status}`;
      tDiv.innerText = task.title;
      tDiv.onclick = (e) => { e.stopPropagation(); editTask(task.id); };
      cell.appendChild(tDiv);
    });
    
    grid.appendChild(cell);
  }
}

function changeMonth(delta) {
  currentDate.setMonth(currentDate.getMonth() + delta);
  renderCalendar();
}


// =============================================
// MODAL & TASK FORM
// =============================================
function populateAssigneeDropdown() {
  const select = document.getElementById('taskAssignee');
  if (typeof window.USERS !== 'undefined') {
    window.USERS.forEach(u => {
      const opt = document.createElement('option');
      opt.value = u.name;
      opt.innerText = `${u.name} (${u.divisi})`;
      select.appendChild(opt);
    });
  }
}

function showTaskModal(taskId = null) {
  const modal = document.getElementById('taskModal');
  const overlay = document.getElementById('taskModalOverlay');
  
  document.getElementById('taskForm').reset();
  
  if (taskId) {
    const task = tasks.find(t => t.id == taskId);
    if (!task) return;
    
    document.getElementById('taskModalTitle').innerText = 'Edit Tugas';
    document.getElementById('taskId').value = task.id;
    document.getElementById('taskType').value = task.type || 'general';
    document.getElementById('taskTitle').value = task.title;
    document.getElementById('taskDesc').value = task.desc || '';
    document.getElementById('taskLink').value = task.link || '';
    document.getElementById('taskAssignee').value = task.assignee || '';
    document.getElementById('taskDueDate').value = task.dueDate || '';
    document.getElementById('taskStatus').value = task.status;
    
    // Content Plan fields
    document.getElementById('cpPlatform').value = task.cpPlatform || '';
    document.getElementById('cpJenis').value = task.cpJenis || '';
    document.getElementById('cpBrief').value = task.cpBrief || '';
    document.getElementById('cpScript').value = task.cpScript || '';
    document.getElementById('cpReferensi').value = task.cpReferensi || '';
    document.getElementById('cpFileJadi').value = task.cpFileJadi || '';
    document.getElementById('cpCaption').value = task.cpCaption || '';
    
    document.getElementById('btnDeleteTask').style.display = 'block';
  } else {
    document.getElementById('taskModalTitle').innerText = 'Buat Tugas Baru';
    document.getElementById('taskId').value = '';
    document.getElementById('taskType').value = 'general';
    document.getElementById('taskLink').value = '';
    
    // Reset CP fields
    document.getElementById('cpPlatform').value = '';
    document.getElementById('cpJenis').value = '';
    document.getElementById('cpBrief').value = '';
    document.getElementById('cpScript').value = '';
    document.getElementById('cpReferensi').value = '';
    document.getElementById('cpFileJadi').value = '';
    document.getElementById('cpCaption').value = '';
    // Set default due date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('taskDueDate').value = today;
    document.getElementById('btnDeleteTask').style.display = 'none';
  }
  
  toggleContentPlanFields();
  overlay.classList.add('active');
  modal.classList.add('active');
}

function closeTaskModal() {
  document.getElementById('taskModalOverlay').classList.remove('active');
  document.getElementById('taskModal').classList.remove('active');
}

function saveTask() {
  const form = document.getElementById('taskForm');
  if(!form.checkValidity()) {
    form.reportValidity();
    return;
  }
  
  const idStr = document.getElementById('taskId').value;
  const taskData = {
    type: document.getElementById('taskType').value,
    title: document.getElementById('taskTitle').value,
    desc: document.getElementById('taskDesc').value,
    link: document.getElementById('taskLink').value,
    assignee: document.getElementById('taskAssignee').value,
    dueDate: document.getElementById('taskDueDate').value,
    status: document.getElementById('taskStatus').value,
    
    // Content Plan fields
    cpPlatform: document.getElementById('cpPlatform').value,
    cpJenis: document.getElementById('cpJenis').value,
    cpBrief: document.getElementById('cpBrief').value,
    cpScript: document.getElementById('cpScript').value,
    cpReferensi: document.getElementById('cpReferensi').value,
    cpFileJadi: document.getElementById('cpFileJadi').value,
    cpCaption: document.getElementById('cpCaption').value
  };
  
  const currentUser = localStorage.getItem('user');
  
  if (idStr) {
    // Edit
    const index = tasks.findIndex(t => t.id == idStr);
    if (index > -1) {
      const oldTask = tasks[index];
      const oldAssignee = oldTask.assignee;
      const oldStatus = oldTask.status;
      
      tasks[index] = { ...oldTask, ...taskData };
      saveSingleTask(tasks[index]);
      
      if (taskData.assignee && taskData.assignee !== oldAssignee && taskData.assignee !== currentUser) {
        notifyUser(taskData.assignee, `Tugas baru diassign ke Anda: ${taskData.title}`, 'assign', taskData.id);
      }
      if (taskData.status === 'done' && oldStatus !== 'done' && oldTask.creator && oldTask.creator !== currentUser) {
        notifyUser(oldTask.creator, `Tugas selesai: ${taskData.title} oleh ${currentUser}`, 'done', taskData.id);
      }
    }
  } else {
    // Create
    const newTask = {
      id: Date.now().toString(),
      creator: currentUser,
      ...taskData
    };
    tasks.push(newTask);
    saveSingleTask(newTask);
    
    if (taskData.assignee && taskData.assignee !== currentUser) {
      notifyUser(taskData.assignee, `Tugas baru diassign ke Anda: ${taskData.title}`, 'assign', newTask.id);
    }
  }
  
  closeTaskModal();
}

function editTask(taskId) {
  showTaskModal(taskId);
}

function deleteTask() {
  const taskId = document.getElementById('taskId').value;
  if(confirm("Yakin ingin menghapus tugas ini?")) {
    tasks = tasks.filter(t => t.id != taskId);
    deleteSingleTask(taskId);
    closeTaskModal();
  }
}

function saveSingleTask(task) {
  fetch('../api/agenda.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'save_task', task: task })
  }).then(res => res.json())
    .then(data => {
      if (data.tasks) {
        tasks = data.tasks;
        renderBoard();
        renderCalendar();
      }
    })
    .catch(err => console.error('Error saving task:', err));
  
  renderBoard();
  renderCalendar();
}

function deleteSingleTask(taskId) {
  fetch('../api/agenda.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'delete_task', taskId: taskId })
  }).then(res => res.json())
    .then(data => {
      if (data.tasks) {
        tasks = data.tasks;
        renderBoard();
        renderCalendar();
      }
    })
    .catch(err => console.error('Error deleting task:', err));
  
  renderBoard();
  renderCalendar();
}

// =============================================
// NOTIFICATIONS
// =============================================
function notifyUser(userId, message, type, taskId) {
  fetch('../api/notifications.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      action: 'add',
      userId: userId,
      message: message,
      type: type,
      taskId: taskId
    })
  }).catch(err => console.error('Error sending notification:', err));
}
