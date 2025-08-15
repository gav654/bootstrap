<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>.login-box
		{
			height: 50%;
			width: 30%;
			border: 1px solid grey;
			margin-left: 35%;
			margin-top: 10%;
			position: relative;
      		box-shadow: 21px 12px 24px 10px rgba(0, 0, 0, .5);
      		background: #dadada;
		}
		.login-header
		{
			text-align: center;
			font-family: "vardhana",cursive;
			font-size: 35px;
			background: linear-gradient(to bottom, #00bfff 0%, #0000ff 100%);
			color:#fff;
			position: relative;
      		box-shadow: 1px 3px 14px  rgba(0, 0, 0, .5);
		}
		.login-body
		{
			padding: 20px;
			line-height: 2;
		}</style>
</head>
<body>
    <div class="login-box" >
	<div class="login-header">Login</div>
	<div class="login-body">
		<form class="get" action="proccess.php">
			<label>num1</label>
			<input type="text" class="form-control" name="">
			<label>num2</label>
			<input type="text" class="form-control" name="">
			<input type="checkbox" value="checked"><b>Remember</b>
			<input type="submit" value="Login" class="form-control btn btn-success " name="">
		</form>
	</div>
</div>
<button type="submit" class="btn btn-success w-100">Submit</button>
</body>
</html>