<?php
require_once __DIR__ . '/config/bootstrap.php';
$user = require_auth();
$translations = translations();

$stmt = db()->prepare('SELECT language_code FROM user_settings WHERE user_id = ? LIMIT 1');
$stmt->execute([$user['id']]);
$settings = $stmt->fetch();
$currentLanguage = $settings['language_code'] ?? 'th';
if (!isset($translations[$currentLanguage])) {
    $currentLanguage = 'th';
}

$t = $translations[$currentLanguage];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLanguage) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(APP_NAME) ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
  <div class="topbar">
    <button class="menu-toggle" id="toggleBtn" aria-label="toggle menu">☰</button>
    <div id="topbarTitle"><?= htmlspecialchars($t['dailyTitle']) ?></div>
    <button class="top-icon-btn hidden" id="topActionBtn" aria-label="top action"></button>
  </div>

  <div class="screen">
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <aside class="sidebar" id="sidebar">
      <div>
        <div class="brand">
          <div class="brand-logo">Swensen's</div>
          <div class="brand-text">
            <div class="brand-title"><?= htmlspecialchars($user['branch_code']) ?><br><?= htmlspecialchars($user['branch_name']) ?></div>
            <div class="brand-sub"><?= htmlspecialchars($user['branch_code']) ?></div>
          </div>
        </div>

        <ul class="menu">
          <li><a href="#" class="nav-link active" data-page="daily"><span><?= htmlspecialchars($t['menuDaily']) ?></span></a></li>
          <li><a href="#" class="nav-link" data-page="weekly"><span><?= htmlspecialchars($t['menuWeekly']) ?></span></a></li>
          <li><a href="#" class="nav-link" data-page="monthly"><span><?= htmlspecialchars($t['menuMonthly']) ?></span></a></li>
          <li><a href="#" class="nav-link" data-page="sync"><span><?= htmlspecialchars($t['menuSync']) ?></span></a></li>
          <li><a href="#" class="nav-link" data-page="settings"><span><?= htmlspecialchars($t['menuSettings']) ?></span></a></li>
        </ul>
      </div>

      <a class="logout" href="logout.php"><span><?= htmlspecialchars($t['logout']) ?></span></a>
    </aside>

    <section class="content">
      <main class="main">
        <div class="form-wrap" id="dailyPage">
          <div class="headline" id="pageTitle"><?= htmlspecialchars($t['dailyTitle']) ?></div>
          <div class="branch-name"><?= htmlspecialchars($user['branch_code'] . '-' . $user['branch_name']) ?></div>
          <div class="subtext" id="pageSubtitle"><?= htmlspecialchars($t['dailySubtitle']) ?></div>
          <div class="input-row">
            <div class="input-icon" id="dateIcon">📅</div>
            <input id="dailyDate" class="date-input" type="date" value="<?= date('Y-m-d') ?>">
          </div>
          <button class="ok-btn" id="submitBtn"><?= htmlspecialchars($t['ok']) ?></button>
        </div>

        <div class="weekly-monthly-wrap hidden" id="weeklyMonthlyPage">
          <div class="headline" id="complexPageTitle"><?= htmlspecialchars($t['weeklyTitle']) ?></div>
          <div class="branch-name"><?= htmlspecialchars($user['branch_code'] . '-' . $user['branch_name']) ?></div>
          <div class="subtext" id="complexPageSubtitle"><?= htmlspecialchars($t['weeklySubtitle']) ?></div>
          <div class="selection-group" id="weeklyFields">
            <div class="selection-col">
              <label id="weekLabel"><?= htmlspecialchars($t['weekLabel']) ?></label>
              <div class="input-row"><input id="weekInput" class="selection-value" type="number" min="1" max="53" value="<?= date('W') ?>"></div>
            </div>
            <div class="selection-col">
              <label id="periodLabelWeekly"><?= htmlspecialchars($t['periodLabel']) ?></label>
              <div class="input-row"><input id="weeklyPeriodInput" class="selection-value period-input" type="number" min="1" max="12" value="<?= date('n') ?>"></div>
            </div>
            <div class="selection-col">
              <label id="yearLabelWeekly"><?= htmlspecialchars($t['yearLabel']) ?></label>
              <div class="input-row"><input id="weeklyYearInput" class="selection-value" type="number" min="2000" max="2100" value="<?= date('Y') ?>"></div>
            </div>
          </div>
          <div class="selection-group hidden" id="monthlyFields">
            <div class="selection-col">
              <label id="periodLabelMonthly"><?= htmlspecialchars($t['periodLabel']) ?></label>
              <div class="input-row"><input id="monthlyPeriodInput" class="selection-value period-input" type="number" min="1" max="12" value="<?= date('n') ?>"></div>
            </div>
            <div class="selection-col">
              <label id="yearLabelMonthly"><?= htmlspecialchars($t['yearLabel']) ?></label>
              <div class="input-row"><input id="monthlyYearInput" class="selection-value" type="number" min="2000" max="2100" value="<?= date('Y') ?>"></div>
            </div>
          </div>
          <button class="ok-btn" id="complexSubmitBtn"><?= htmlspecialchars($t['enterButton']) ?></button>
        </div>

        <div class="settings-wrap hidden" id="settingsPage">
          <div class="settings-header">
            <div class="headline" id="settingsTitle" style="margin-bottom:0;text-align:center"><?= htmlspecialchars($t['settingsTitle']) ?></div>
            <button class="save-btn" id="saveSettingsBtn" aria-label="save settings">💾</button>
          </div>
          <div class="language-row">
            <div class="language-card <?= $currentLanguage === 'th' ? 'active' : '' ?>" id="langTH" role="button" tabindex="0" aria-pressed="<?= $currentLanguage === 'th' ? 'true' : 'false' ?>">
              <span class="language-radio"></span>
              <span class="language-card-text" data-i18n="thai"><?= htmlspecialchars($t['thai']) ?></span>
            </div>
            <div class="language-card <?= $currentLanguage === 'en' ? 'active' : '' ?>" id="langEN" role="button" tabindex="0" aria-pressed="<?= $currentLanguage === 'en' ? 'true' : 'false' ?>">
              <span class="language-radio"></span>
              <span class="language-card-text" data-i18n="english"><?= htmlspecialchars($t['english']) ?></span>
            </div>
          </div>
        </div>

        <div class="sync-wrap hidden" id="syncPage">
          <div class="sync-toolbar">
            <div class="sync-left">
              <span class="sync-title-small" id="syncSmallTitle"><?= htmlspecialchars($t['syncSmallTitle']) ?></span>
              <span class="legend-item"><span class="legend-box black"></span><span id="readyToSyncText"><?= htmlspecialchars($t['readyToSync']) ?></span></span>
              <span class="legend-item" style="color:#ff3b3b"><span class="legend-box red"></span><span id="draftText"><?= htmlspecialchars($t['draft']) ?></span></span>
            </div>
            <div class="sync-branch"><span><?= htmlspecialchars($user['branch_code'] . '-' . $user['branch_name']) ?></span></div>
          </div>
          <div class="sync-table-head">
            <div id="countingTypeHead"><?= htmlspecialchars($t['countingType']) ?></div>
            <div id="countingDateHead"><?= htmlspecialchars($t['countingDate']) ?></div>
            <div id="syncHead"><?= htmlspecialchars($t['syncHead']) ?></div>
            <div id="actionHead"><?= htmlspecialchars($t['actionsHead']) ?></div>
          </div>
          <div class="sync-table-body" id="syncTableBody"></div>
        </div>

        <div class="entry-wrap hidden" id="entryPage">
          <div class="entry-header">
            <div class="entry-title" id="entryTitle"></div>
            <div class="entry-subtitle" id="entryBranchName"><?= htmlspecialchars($user['branch_code'] . '-' . $user['branch_name']) ?></div>
          </div>
          <div class="entry-card">
            <div class="entry-filter-row">
              <div class="entry-field">
                <label id="entryCategoryLabel"><?= htmlspecialchars($t['entryCategoryLabel']) ?></label>
                <select id="entryCategorySelect"></select>
              </div>
              <div class="entry-field">
                <label id="entryCountTypeLabel"><?= htmlspecialchars($t['entryCountTypeLabel']) ?></label>
                <input id="entryCountType" type="text" readonly>
              </div>
              <div class="entry-field">
                <label id="entryDateLabel"><?= htmlspecialchars($t['entryDateLabel']) ?></label>
                <input id="entryDate" type="text" readonly>
              </div>
            </div>
            <div class="entry-table-wrap">
              <div class="entry-table-head">
                <div id="entryItemHead"><?= htmlspecialchars($t['entryItemHead']) ?></div>
                <div id="entryCostHead"><?= htmlspecialchars($t['entryCostHead']) ?></div>
                <div id="entryUnitHead"><?= htmlspecialchars($t['entryUnitHead']) ?></div>
                <div id="entryCountHead"><?= htmlspecialchars($t['entryCountHead']) ?></div>
              </div>
              <div id="entryTableBody"></div>
            </div>
            <div class="entry-grid" style="margin-top:18px;">
              <div class="entry-field">
                <label id="entryDocLabel"><?= htmlspecialchars($t['entryDocLabel']) ?></label>
                <input id="entryDocNo" type="text" placeholder="<?= htmlspecialchars($t['documentPlaceholder']) ?>">
              </div>
              <div class="entry-field">
                <label id="entryStatusLabel"><?= htmlspecialchars($t['entryStatusLabel']) ?></label>
                <select id="entryStatus"></select>
              </div>
              <div class="entry-field full">
                <label id="entryRemarkLabel"><?= htmlspecialchars($t['entryRemarkLabel']) ?></label>
                <textarea id="entryRemark" placeholder="<?= htmlspecialchars($t['remarkPlaceholder']) ?>"></textarea>
              </div>
            </div>
            <div class="entry-actions">
              <button class="secondary-btn" id="entryCancelBtn"><?= htmlspecialchars($t['entryCancel']) ?></button>
              <button class="primary-btn" id="entrySaveBtn"><?= htmlspecialchars($t['entrySave']) ?></button>
            </div>
          </div>
        </div>
      </main>
    </section>
  </div>
</div>
<script>
window.APP_BOOTSTRAP = <?= json_encode([
    'user' => $user,
    'language' => $currentLanguage,
    'translations' => $translations,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="assets/app.js"></script>
</body>
</html>
