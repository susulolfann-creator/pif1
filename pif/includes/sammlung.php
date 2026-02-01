<?php
session_start();
require_once '../functions/db.php';
require_once '../functions/user.php';
require_once '../functions/collection.php';
require_once '../functions/measurement.php';
require_once '../functions/friend.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: ../index.php');
    exit;
}

$username = $_SESSION['username'];
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $name = $_POST['name'] ?? '';
                $description = $_POST['description'] ?? '';
                $serialNumber = $_POST['serialNumber'] ?? '';
                $startDate = $_POST['startDate'] ?? '';
                $endDate = $_POST['endDate'] ?? '';
                
                if ($name && $serialNumber && $startDate && $endDate) {
                    $result = createCollection($username, $name, $description, $serialNumber, $startDate, $endDate);
                    $message = $result['message'];
                    $messageType = $result['success'] ? 'success' : 'error';
                }
                break;
                
            case 'rename':
                $collectionId = $_POST['collectionId'] ?? 0;
                $newName = $_POST['newName'] ?? '';
                $newDescription = $_POST['newDescription'] ?? '';
                
                if ($collectionId && $newName) {
                    $result = renameCollection($collectionId, $newName, $newDescription, $username);
                    $message = $result['message'];
                    $messageType = $result['success'] ? 'success' : 'error';
                }
                break;
                
            case 'delete':
                $collectionId = $_POST['collectionId'] ?? 0;
                
                if ($collectionId) {
                    $result = deleteCollection($collectionId, $username);
                    $message = $result['message'];
                    $messageType = $result['success'] ? 'success' : 'error';
                }
                break;
                
            case 'share':
                $collectionId = $_POST['collectionId'] ?? 0;
                $friendUsername = $_POST['friendUsername'] ?? '';
                
                if ($collectionId && $friendUsername) {
                    $result = shareCollection($collectionId, $friendUsername, $username);
                    $message = $result['message'];
                    $messageType = $result['success'] ? 'success' : 'error';
                }
                break;
                
            case 'unshare':
                $collectionId = $_POST['collectionId'] ?? 0;
                $friendUsername = $_POST['friendUsername'] ?? '';
                
                if ($collectionId && $friendUsername) {
                    $result = unshareCollection($collectionId, $friendUsername, $username);
                    $message = $result['message'];
                    $messageType = $result['success'] ? 'success' : 'error';
                }
                break;
        }
    }
}

// Get user's collections
$myCollections = getUserCollections($username);
$sharedCollections = getSharedCollections($username);
$friends = getFriends($username);
$sensors = getSensors();

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sammlungen - PIF System</title>
    <link rel="stylesheet" href="../style/main.css">
    <link rel="stylesheet" href="../style/sammlung.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main>
        <div class="container">
            <h1>Meine Sammlungen</h1>
            
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Create Collection -->
            <section class="create-section">
                <h2>Neue Sammlung erstellen</h2>
                <form method="POST" class="collection-form">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="form-group">
                        <label for="name">Name der Sammlung*</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Beschreibung</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="serialNumber">Sensor*</label>
                        <select id="serialNumber" name="serialNumber" required>
                            <option value="">-- Sensor auswählen --</option>
                            <?php foreach ($sensors as $sensor): ?>
                                <option value="<?php echo htmlspecialchars($sensor['pk_serialNumber']); ?>">
                                    <?php echo htmlspecialchars($sensor['pk_serialNumber'] . ' - ' . $sensor['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="startDate">Von*</label>
                            <input type="datetime-local" id="startDate" name="startDate" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="endDate">Bis*</label>
                            <input type="datetime-local" id="endDate" name="endDate" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Sammlung erstellen</button>
                </form>
            </section>
            
            <!-- My Collections -->
            <section class="collections-section">
                <h2>Meine Sammlungen (<?php echo count($myCollections); ?>)</h2>
                
                <?php if (empty($myCollections)): ?>
                    <p class="no-data">Noch keine Sammlungen erstellt.</p>
                <?php else: ?>
                    <div class="collections-grid">
                        <?php foreach ($myCollections as $collection): ?>
                            <?php 
                                $measurementCount = countCollectionMeasurements($collection['pk_collection']);
                                $sharedWith = getCollectionSharedWith($collection['pk_collection']);
                            ?>
                            <div class="collection-card">
                                <div class="collection-header">
                                    <h3><?php echo htmlspecialchars($collection['name']); ?></h3>
                                    <span class="measurement-count"><?php echo $measurementCount; ?> Messungen</span>
                                </div>
                                
                                <?php if ($collection['description']): ?>
                                    <p class="collection-description">
                                        <?php echo htmlspecialchars($collection['description']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($sharedWith)): ?>
                                    <div class="shared-info">
                                        <strong>Geteilt mit:</strong>
                                        <ul>
                                            <?php foreach ($sharedWith as $sharedUser): ?>
                                                <li>
                                                    <?php echo htmlspecialchars($sharedUser); ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="unshare">
                                                        <input type="hidden" name="collectionId" value="<?php echo $collection['pk_collection']; ?>">
                                                        <input type="hidden" name="friendUsername" value="<?php echo htmlspecialchars($sharedUser); ?>">
                                                        <button type="submit" class="btn-small btn-danger">Entfernen</button>
                                                    </form>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="collection-actions">
                                    <a href="../messungen.php?collection=<?php echo $collection['pk_collection']; ?>" class="btn btn-secondary">
                                        Anzeigen
                                    </a>
                                    
                                    <button onclick="showRenameModal(<?php echo $collection['pk_collection']; ?>, '<?php echo htmlspecialchars($collection['name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($collection['description'], ENT_QUOTES); ?>')" class="btn btn-secondary">
                                        Bearbeiten
                                    </button>
                                    
                                    <?php if (!empty($friends)): ?>
                                        <button onclick="showShareModal(<?php echo $collection['pk_collection']; ?>)" class="btn btn-secondary">
                                            Teilen
                                        </button>
                                    <?php endif; ?>
                                    
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Sammlung wirklich löschen?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="collectionId" value="<?php echo $collection['pk_collection']; ?>">
                                        <button type="submit" class="btn btn-danger">Löschen</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            
            <!-- Shared Collections -->
            <section class="collections-section">
                <h2>Mit mir geteilte Sammlungen (<?php echo count($sharedCollections); ?>)</h2>
                
                <?php if (empty($sharedCollections)): ?>
                    <p class="no-data">Keine geteilten Sammlungen.</p>
                <?php else: ?>
                    <div class="collections-grid">
                        <?php foreach ($sharedCollections as $collection): ?>
                            <?php $measurementCount = countCollectionMeasurements($collection['pk_collection']); ?>
                            <div class="collection-card shared">
                                <div class="collection-header">
                                    <h3><?php echo htmlspecialchars($collection['name']); ?></h3>
                                    <span class="measurement-count"><?php echo $measurementCount; ?> Messungen</span>
                                </div>
                                
                                <p class="collection-owner">
                                    Von: <?php echo htmlspecialchars($collection['fk_user_creates']); ?>
                                </p>
                                
                                <?php if ($collection['description']): ?>
                                    <p class="collection-description">
                                        <?php echo htmlspecialchars($collection['description']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="collection-actions">
                                    <a href="../messungen.php?collection=<?php echo $collection['pk_collection']; ?>" class="btn btn-secondary">
                                        Anzeigen
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
    
    <!-- Rename Modal -->
    <div id="renameModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeRenameModal()">&times;</span>
            <h2>Sammlung bearbeiten</h2>
            <form method="POST">
                <input type="hidden" name="action" value="rename">
                <input type="hidden" id="renameCollectionId" name="collectionId">
                
                <div class="form-group">
                    <label for="newName">Neuer Name*</label>
                    <input type="text" id="newName" name="newName" required>
                </div>
                
                <div class="form-group">
                    <label for="newDescription">Neue Beschreibung</label>
                    <textarea id="newDescription" name="newDescription" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Speichern</button>
                <button type="button" class="btn btn-secondary" onclick="closeRenameModal()">Abbrechen</button>
            </form>
        </div>
    </div>
    
    <!-- Share Modal -->
    <div id="shareModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeShareModal()">&times;</span>
            <h2>Sammlung teilen</h2>
            <form method="POST">
                <input type="hidden" name="action" value="share">
                <input type="hidden" id="shareCollectionId" name="collectionId">
                
                <div class="form-group">
                    <label for="friendUsername">Mit Freund teilen*</label>
                    <select id="friendUsername" name="friendUsername" required>
                        <option value="">-- Freund auswählen --</option>
                        <?php foreach ($friends as $friend): ?>
                            <option value="<?php echo htmlspecialchars($friend['pk_username']); ?>">
                                <?php echo htmlspecialchars($friend['firstName'] . ' ' . $friend['lastName'] . ' (' . $friend['pk_username'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Teilen</button>
                <button type="button" class="btn btn-secondary" onclick="closeShareModal()">Abbrechen</button>
            </form>
        </div>
    </div>
    
    <script src="../js/modal.js"></script>
    <script>
        function showRenameModal(id, name, description) {
            document.getElementById('renameCollectionId').value = id;
            document.getElementById('newName').value = name;
            document.getElementById('newDescription').value = description;
            document.getElementById('renameModal').style.display = 'block';
        }
        
        function closeRenameModal() {
            document.getElementById('renameModal').style.display = 'none';
        }
        
        function showShareModal(id) {
            document.getElementById('shareCollectionId').value = id;
            document.getElementById('shareModal').style.display = 'block';
        }
        
        function closeShareModal() {
            document.getElementById('shareModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const renameModal = document.getElementById('renameModal');
            const shareModal = document.getElementById('shareModal');
            
            if (event.target == renameModal) {
                closeRenameModal();
            }
            if (event.target == shareModal) {
                closeShareModal();
            }
        }
    </script>
</body>
</html>
