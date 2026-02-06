<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $event_date = sanitize($_POST['event_date']);
    $event_time = sanitize($_POST['event_time']);
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);
    $event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;

    // Validate inputs
    if (empty($title) || empty($event_date) || empty($event_time) || empty($location) || empty($description)) {
        setFlashMessage('error', 'All fields are required');
    } else {
        // Handle image upload
        $image_path = '';
        
        if ($event_id > 0) {
            // Editing existing event
            $existing_event = getEventById($conn, $event_id);
            $image_path = $existing_event['image_path'];
        }

        if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadImage($_FILES['event_image']);
            
            if ($upload_result['success']) {
                // Delete old image if exists
                if ($event_id > 0 && !empty($existing_event['image_path'])) {
                    deleteImage('../' . $existing_event['image_path']);
                }
                $image_path = 'uploads/events/' . $upload_result['filename'];
            } else {
                setFlashMessage('error', $upload_result['message']);
                header('Location: events.php');
                exit();
            }
        }

        if ($event_id > 0) {
            // Update existing event
            if (!empty($image_path)) {
                $sql = "UPDATE events SET title = :title, event_date = :event_date, event_time = :event_time, 
                        location = :location, description = :description, image_path = :image_path WHERE id = :id";
            } else {
                $sql = "UPDATE events SET title = :title, event_date = :event_date, event_time = :event_time, 
                        location = :location, description = :description WHERE id = :id";
            }
            $stmt = $conn->prepare($sql);
            if (!empty($image_path)) {
                $stmt->bindParam(':image_path', $image_path);
            }
            $stmt->bindParam(':id', $event_id);
            $message = 'Event updated successfully!';
        } else {
            // Insert new event
            if (empty($image_path)) {
                setFlashMessage('error', 'Please upload an image');
                header('Location: events.php');
                exit();
            }

            $sql = "INSERT INTO events (title, event_date, event_time, location, description, image_path) 
                    VALUES (:title, :event_date, :event_time, :location, :description, :image_path)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':image_path', $image_path);
            $message = 'Event added successfully!';
        }

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':event_date', $event_date);
        $stmt->bindParam(':event_time', $event_time);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':description', $description);

        if ($stmt->execute()) {
            setFlashMessage('success', $message);
        } else {
            setFlashMessage('error', 'Failed to save event');
        }

        header('Location: events.php');
        exit();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $event_id = intval($_GET['delete']);
    $event = getEventById($conn, $event_id);
    
    if ($event) {
        deleteImage('../' . $event['image_path']);
        
        $sql = "DELETE FROM events WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $event_id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Event deleted successfully!');
        } else {
            setFlashMessage('error', 'Failed to delete event');
        }
    }
    
    header('Location: events.php');
    exit();
}

// Get event for editing
$edit_event = null;
if (isset($_GET['edit'])) {
    $edit_event = getEventById($conn, intval($_GET['edit']));
}

// Get all events
$events = getEvents($conn);
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body class="admin-body">
    <nav class="admin-nav">
        <div class="admin-nav-container">
            <div class="logo">LUXE ADMIN</div>
            <div class="admin-user">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <aside class="admin-sidebar">
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li class="active"><a href="events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
                <li><a href="menu.php"><i class="fas fa-utensils"></i> Manage Menu</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a></li>
            </ul>
        </aside>

        <main class="admin-main">
            <div class="dashboard-header">
                <h1>Manage Events</h1>
                <p>Add, edit, or delete events</p>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <div class="admin-content-grid">
                <!-- Add/Edit Event Form -->
                <div class="admin-card">
                    <h2><?php echo $edit_event ? 'Edit Event' : 'Add New Event'; ?></h2>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <?php if ($edit_event): ?>
                        <input type="hidden" name="event_id" value="<?php echo $edit_event['id']; ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="title">Event Title *</label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo $edit_event ? htmlspecialchars($edit_event['title']) : ''; ?>">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_date">Event Date *</label>
                                <input type="date" id="event_date" name="event_date" required 
                                       value="<?php echo $edit_event ? $edit_event['event_date'] : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="event_time">Event Time *</label>
                                <input type="time" id="event_time" name="event_time" required 
                                       value="<?php echo $edit_event ? $edit_event['event_time'] : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="location">Location *</label>
                            <input type="text" id="location" name="location" required 
                                   value="<?php echo $edit_event ? htmlspecialchars($edit_event['location']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="4" required><?php echo $edit_event ? htmlspecialchars($edit_event['description']) : ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="event_image">Event Image <?php echo $edit_event ? '(Leave empty to keep current)' : '*'; ?></label>
                            <input type="file" id="event_image" name="event_image" accept="image/*" 
                                   <?php echo !$edit_event ? 'required' : ''; ?>>
                            <small>Max size: 5MB. Formats: JPG, PNG, GIF</small>
                            <?php if ($edit_event && $edit_event['image_path']): ?>
                            <div class="current-image">
                                <img src="../<?php echo htmlspecialchars($edit_event['image_path']); ?>" 
                                     alt="Current image" style="max-width: 200px; margin-top: 10px; border-radius: 5px;">
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?php echo $edit_event ? 'Update Event' : 'Add Event'; ?>
                            </button>
                            <?php if ($edit_event): ?>
                            <a href="events.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Events List -->
                <div class="admin-card">
                    <h2>All Events (<?php echo count($events); ?>)</h2>
                    
                    <?php if (empty($events)): ?>
                    <p class="no-data">No events found. Add your first event!</p>
                    <?php else: ?>
                    <div class="items-list">
                        <?php foreach ($events as $event): ?>
                        <div class="item-card">
                            <div class="item-image">
                                <img src="../<?php echo htmlspecialchars($event['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($event['title']); ?>">
                            </div>
                            <div class="item-details">
                                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                <p><i class="fas fa-calendar"></i> <?php echo formatDate($event['event_date']); ?> 
                                   at <?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                                <p class="description"><?php echo htmlspecialchars($event['description']); ?></p>
                            </div>
                            <div class="item-actions">
                                <a href="?edit=<?php echo $event['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $event['id']; ?>" class="btn-icon btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this event?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>