<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CHAT BOX</title>

<style type="text/css">

    @font-face{
    	font-family: headfont;
    	src: url(ui/font/TitanOne-Regular.ttf);

    }
    @font-face{
    	font-family: profilefont;
    	src: url(ui/font/IBMPlexMono-Bold.ttf);

    }
	#wrapper{
		max-width: 900px;
		min-height: 400px;
		display: flex;
		margin: auto;
		color: white;
		font-family: profilefont;
	}

	#left_pannel{
		flex: 1;
		min-height: 500px;
		background-color: #27344b;
		text-align: center;
		}

    #profile_image{
    	width: 50%;
    	border: solid thin white;
    	border-radius: 50%;
    	margin: 10px;

    }
#left_pannel label{
    width: 100%;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
    background-color: #404b56;
    border-bottom: solid thin #ffffff55;
    cursor: pointer;
    padding: 5px 10px;
    box-sizing: border-box;
    transition: all 1s ease;
}
#left_pannel label:hover{

    background-color: #778593;
}

#left_pannel label img{
    width: 20px;
}
	#right_pannel{
		flex: 4;
		min-height: 400px;
		background-color: white;
		text-align: center;

	}
#header{
background-color: #485b6c;
height: 70px;
font-size: 40px;
text-align: center;
font-family: headfont;

}
#inner_left_pannel{
	background-color: #383c48;
	flex: 1;
	min-height: 430px;

}
#inner_right_pannel{
	background-color: #f2f7f8;
	flex: 2;
	min-height: 430px;

}

</style>
</head>

<body>

<div id="wrapper">

	<div id="left_pannel">
		<div style="padding: 10px;">
		<img id="profile_image" src="ui/image/male2.jpg">
		<br>
		Andrew Magtubo<br>
		<span style="font-size: 12px;opacity: 0.5;">AndrewMagtubo@email.com</span>
		<br>
		<br>
		<br>
		<br>
		<div>
         <label for="box">chat <img src="ui/icons/comments.png"></label>
         <label>contacts <img src="ui/icons/users.png"></label>
         <label>settings <img src="ui/icons/settings.png"></label>
        </div>


		</div>
	</div>

	<div id="right_pannel">
		<div id="header">HELLOW</div>

		<div id="container" style="display: flex;">
			<div id="inner_left_pannel">
				<input type="checkbox" id="box" name="">
			</div>
			<div id="inner_right_pannel"></div>
		</div>
	</div>

</div>

</body>
</html>