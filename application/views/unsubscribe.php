<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Unsubscribe / Delete Account</title>
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  padding: 20px;
  max-width: 600px;
  margin: 0 auto;
}
* { box-sizing: border-box; }

.alert {
  padding: 12px 15px;
  margin-bottom: 15px;
  border-radius: 4px;
  font-size: 14px;
}
.alert-success {
  background-color: #e6f4ea;
  color: #137333;
  border: 1px solid #b7dfbf;
}
.alert-error {
  background-color: #fce8e6;
  color: #c5221f;
  border: 1px solid #f5c2c0;
}

.form-inline {
  display: flex;
  flex-flow: row wrap;
  align-items: center;
}

.form-inline label {
  margin: 5px 10px 5px 0;
}

.form-inline input {
  flex: 1;
  min-width: 220px;
  vertical-align: middle;
  margin: 5px 10px 5px 0;
  padding: 10px;
  background-color: #fff;
  border: 1px solid #ddd;
}

.form-inline button {
  padding: 10px 20px;
  background-color: #c5221f;
  border: 1px solid #c5221f;
  color: white;
  cursor: pointer;
}

.form-inline button:hover {
  background-color: #a50e0e;
}

@media (max-width: 600px) {
  .form-inline input {
    margin: 10px 0;
    width: 100%;
  }

  .form-inline {
    flex-direction: column;
    align-items: stretch;
  }
}
</style>
</head>
<body>

<h2>Delete Account</h2>
<p>Enter your registered email address below to permanently delete your account and all associated devices.</p>

<?php if (!empty($message)): ?>
  <div class="alert <?php echo ($status === 'success') ? 'alert-success' : 'alert-error'; ?>">
    <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
  </div>
<?php endif; ?>

<form class="form-inline" action="" method="post" onsubmit="return confirm('Are you sure you want to permanently delete this account and all its devices?');">
  <label for="email_id">Email Address:</label>
  <input
    type="email"
    id="email_id"
    name="email_id"
    placeholder="Enter Email Address"
    value="<?php echo htmlspecialchars($email_id, ENT_QUOTES, 'UTF-8'); ?>"
    required
  >
  <button type="submit">Delete Account</button>
</form>

</body>
</html>
