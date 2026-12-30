<?php // The user form controls, shared by register.php and users.php ?>
<div>
    <label for="id">ID</label>
    <input type="text" id="id" name="id" placeholder="Auto" readonly>
</div>
<div>
    <label for="first_name">First name</label>
    <input type="text" id="first_name" name="first_name" maxlength="50" required>
</div>
<div>
    <label for="last_name">Last name</label>
    <input type="text" id="last_name" name="last_name" maxlength="50" required>
</div>
<div>
    <label for="sex">Sex</label>
    <select id="sex" name="sex" required>
        <option value="">Choose</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select>
</div>
<div>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" minlength="3" maxlength="50" required>
</div>
<div>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="6" required>
</div>
<div>
    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone" maxlength="16" required>
</div>
<div>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="100" required>
</div>
<div>
    <label for="photo">Profile picture</label>
    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png">
</div>
<div>
    <label for="user_type">User type</label>
    <select id="user_type" name="user_type">
        <option value="user">User</option>
        <?php if ($is_admin) { ?><option value="admin">Admin</option><?php } ?>
    </select>
</div>
<div>
    <label for="status">User status</label>
    <select id="status" name="status">
        <option value="active">Active</option>
        <?php if ($is_admin) { ?><option value="not active">Not active</option><?php } ?>
    </select>
</div>
