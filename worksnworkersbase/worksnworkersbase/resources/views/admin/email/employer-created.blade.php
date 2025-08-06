<!doctype html>
<html>

<body style="margin: 0 auto; font-family: Verdana, Geneva, Tahoma, sans-serif;">
    <p>Dear {{ $user->name }},</p>
	<p>Site Admin has created an employer account for you to access.</p>
	<p><strong><u>Login Details:</u></strong></p>
    <p><strong>Email: </strong> {{ $user->email }}</p>
    <p><strong>Password: </strong> {{ $password }}</p>
    <p><strong>Note: </strong> Please don't share your password with anyone.</p>
</body>

</html>