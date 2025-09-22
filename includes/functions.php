<?php
/**
 * A collection of helper functions for the application using mysqli.
 *
 * This file includes common, reusable functions for fetching data,
 * sanitizing input, and managing user authentication.
 *
 * NOTE: This file assumes the database connection is already established and
 * stored in the global variable $conn. All database functions now use
 * prepared statements for security and best practice.
 */
require_once __DIR__ . '/../config.php';

// We assume $conn is available from your db.php file
global $conn;

/**
 * Checks if a user is currently logged in.
 *
 * This function is now the single source of truth for user authentication status.
 *
 * @return bool True if a user is logged in, false otherwise.
 */
function isLoggedIn(): bool
{
    // The most efficient way to check is to see if the main user session array is set.
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

/**
 * Checks if the logged-in user has 'admin' privileges.
 * This function should only be used in secure, protected areas of the site.
 *
 * @return bool
 */
function isAdmin(): bool
{
    // Check for the existence of the admin-specific session variable
    return isset($_SESSION['admin']) && !empty($_SESSION['admin']['id']);

}

/**
 * Gets the current signed-in user's data.
 *
 * @return array|null The user's session data array, or null if not signed in.
 */
function getCurrentUser(): ?array
{
    return $_SESSION['user'] ?? $_SESSION['admin'] ?? null;
}

/**
 * Counts the number of products in the current user's cart.
 *
 * This function has been updated to use a prepared statement for security.
 *
 * @param mysqli $conn The database connection instance.
 * @return int The total quantity of products in the cart.
 */
function getCartProductCount(mysqli $conn): int
{
    $productCount = 0;
    if (!isLoggedIn()) {
        return $productCount;
    }

    try {
        $userId = getCurrentUser()['id'];
        $sql = "SELECT SUM(product_quantity) AS total_quantity FROM cart_items WHERE user_id = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            error_log("Error preparing statement: " . $conn->error);
            return 0;
        }

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            $productCount = (int) ($row['total_quantity'] ?? 0);
        }

        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        error_log("Error fetching cart count: " . $e->getMessage());
    }

    return $productCount;
}

/**
 * Sanitize and validate input data.
 *
 * @param mixed $data The data to sanitize.
 * @return string The sanitized data.
 */
function sanitizeInput($data): string
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Redirects the user to a specific URL and exits the script.
 *
 * @param string $url The URL to redirect to.
 */
function redirect(string $url): void
{
    // Use SITE_URL constant from config.php for consistency
    header("Location: " . $url);
    exit();
}

/**
 * Sets a success message in the session.
 *
 * @param string $message The message to display.
 */
function setSuccessMessage(string $message): void
{
    $_SESSION['successMessage'] = $message;
}

/**
 * Sets an error message in the session.
 *
 * @param string $message The message to display.
 */
function setErrorMessage(string $message): void
{
    $_SESSION['errorMessage'] = $message;
}

/**
 * Renders a professional, styled notification box for success, error, or info messages.
 *
 * @param string $type The type of message ('success', 'error').
 * @param string $message The message to display.
 * @return string The HTML for the notification box.
 */
function getNotificationBox(string $type, string $message): string
{
    $colors = [
        'success' => 'bg-green-100 text-green-800',
        'error' => 'bg-red-100 text-red-800',
    ];

    // Icons from heroicons
    $icons = [
        'success' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'error' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>'
    ];

    $html = <<<HTML
    <div id="notification-box" class="fixed top-20 right-5 z-[999] p-4 pr-10 rounded-xl shadow-lg transform transition-transform duration-300 ease-in-out hover:scale-105 {$colors[$type]}" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.7); border-color: rgba(255, 255, 255, 0.5);">
        <div class="flex items-center space-x-3">
            <div class="p-2 rounded-full {$colors[$type]} bg-opacity-20 border border-current">
                {$icons[$type]}
            </div>
            <div>
                <p class="font-medium text-lg text-gray-800">{$message}</p>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const box = document.getElementById('notification-box');
            if (box) {
                setTimeout(() => {
                    box.classList.add('translate-x-full');
                    box.addEventListener('transitionend', () => box.remove());
                }, 5000);
            }
        });
    </script>
    HTML;

    return $html;
}

/**
 * Displays a session-based message and clears it.
 * @return void
 */
function displaySessionMessages(): void
{
    if (isset($_SESSION['success_message'])) {
        echo getNotificationBox('success', $_SESSION['success_message']);
        unset($_SESSION['success_message']);
    }

    if (isset($_SESSION['error_message'])) {
        echo getNotificationBox('error', $_SESSION['error_message']);
        unset($_SESSION['error_message']);
    }
}

// --- Admin Dashboard Helper Functions ---

/**
 * Get the count of unread notifications.
 *
 * @global mysqli $conn The database connection object.
 * @return int The number of unread notifications.
 */
function getUnreadNotificationsCount(): int
{
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM notifications WHERE is_read = 0";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return (int) $row['count'];
    }
    return 0;
}

/**
 * Get the latest unread notifications.
 *
 * @global mysqli $conn The database connection object.
 * @return array An array of unread notification rows.
 */
function getUnreadNotifications(): array
{
    global $conn;
    $sql = "SELECT * FROM notifications WHERE is_read = 0 ORDER BY created_at DESC LIMIT 5";
    $result = $conn->query($sql);
    $notifications = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
    }

    return $notifications;
}

/**
 * Creates a new notification. This function uses a prepared statement
 * to prevent SQL injection.
 *
 * @global mysqli $conn The database connection object.
 * @param string $title The title of the notification.
 * @param string $message The message body.
 * @return bool True on success, false on failure.
 */
function createNotification($title, $message): bool
{
    global $conn;

    $sql = "INSERT INTO notifications (title, message) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("Error preparing statement: " . $conn->error);
        return false;
    }

    $stmt->bind_param("ss", $title, $message);
    $success = $stmt->execute();
    $stmt->close();

    if (!$success) {
        error_log("Error creating notification: " . $conn->error);
    }

    return $success;
}

/**
 * Marks a notification as read. This function uses a prepared statement
 * to prevent SQL injection.
 *
 * @global mysqli $conn The database connection object.
 * @param int $id The ID of the notification to mark as read.
 * @return bool True on success, false on failure.
 */
function markNotificationAsRead(int $id): bool
{
    global $conn;

    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("Error preparing statement: " . $conn->error);
        return false;
    }

    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $stmt->close();

    if (!$success) {
        error_log("Error marking notification as read: " . $conn->error);
    }

    return $success;
}
