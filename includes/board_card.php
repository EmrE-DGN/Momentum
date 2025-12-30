<div class="task-card" id="task-<?php echo $task['id']; ?>" draggable="true" ondragstart="drag(event)">
    <div class="card-badges">
        <span class="badge badge-<?php echo strtolower($task['category']); ?>">
            <?php echo __(strtolower($task['category'])); ?>
        </span>
        
        <?php 
            if($task['priority'] == 'High') echo '<span class="priority-high"><i class="fa-solid fa-flag"></i></span>';
            elseif($task['priority'] == 'Medium') echo '<span class="priority-medium"><i class="fa-solid fa-flag"></i></span>';
            elseif($task['priority'] == 'Low') echo '<span class="priority-low"><i class="fa-solid fa-flag"></i></span>';
        ?>
    </div>
    
    <div class="card-title"><?php echo e($task['title']); ?></div>
    
    <div class="card-footer">
        <?php if($task['due_date']): ?>
            <div class="card-date <?php echo (strtotime($task['due_date']) < time()) ? 'overdue' : ''; ?>">
                <i class="fa-regular fa-clock"></i> 
                <?php echo date('d.m', strtotime($task['due_date'])); ?>
            </div>
        <?php else: ?>
            <div></div> 
        <?php endif; ?>
    </div>
</div>
