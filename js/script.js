document.addEventListener('DOMContentLoaded', () => {
    // Add task handling
    const addTaskForm = document.getElementById('add-task-form');
    if (addTaskForm) {
        addTaskForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const titleInput = document.getElementById('task_title');
            const boardId = document.getElementById('board_id').value;
            const title = titleInput.value.trim();

            if (title) {
                fetch('task_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'add', board_id: boardId, title: title })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const todoList = document.querySelector('#col-todo .task-list');
                        const card = document.createElement('div');
                        card.className = 'task-card';
                        card.draggable = true;
                        card.dataset.id = data.id;
                        card.innerHTML = `
                            <span>${data.title}</span>
                            <button class="delete-task-btn" onclick="deleteTask(${data.id})">×</button>
                        `;
                        todoList.appendChild(card);
                        setupDragAndDropForCard(card);
                        titleInput.value = '';
                    } else {
                        alert(data.error || 'Failed to add task');
                    }
                })
                .catch(err => console.error(err));
            }
        });
    }

    // Initialize drag and drop
    const taskCards = document.querySelectorAll('.task-card');
    const columns = document.querySelectorAll('.kanban-column');

    taskCards.forEach(setupDragAndDropForCard);

    columns.forEach(column => {
        column.addEventListener('dragover', (e) => {
            e.preventDefault();
            column.classList.add('drag-over');
        });

        column.addEventListener('dragleave', () => {
            column.classList.remove('drag-over');
        });

        column.addEventListener('drop', (e) => {
            e.preventDefault();
            column.classList.remove('drag-over');
            const draggingCard = document.querySelector('.dragging');
            if (draggingCard) {
                const taskList = column.querySelector('.task-list');
                taskList.appendChild(draggingCard);
                
                // Update in DB
                const taskId = draggingCard.dataset.id;
                const newStatus = column.dataset.status;
                
                fetch('task_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'update_status', task_id: taskId, status: newStatus })
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        alert(data.error || 'Failed to update task status');
                        location.reload(); // Reload to restore correct state
                    }
                })
                .catch(err => {
                    console.error(err);
                    location.reload();
                });
            }
        });
    });

    function setupDragAndDropForCard(card) {
        card.addEventListener('dragstart', () => {
            card.classList.add('dragging');
        });
        card.addEventListener('dragend', () => {
            card.classList.remove('dragging');
        });
    }
});

function deleteTask(id) {
    if (confirm('Delete this task?')) {
        fetch('task_actions.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete', task_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const card = document.querySelector(`.task-card[data-id="${id}"]`);
                if (card) card.remove();
            } else {
                alert(data.error || 'Failed to delete task');
            }
        })
        .catch(err => console.error(err));
    }
}
