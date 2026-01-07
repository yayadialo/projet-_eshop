<?php 
class Session {
	public static function init(){
		session_start();
	}
	public static function set($key ,$val){
		$_SESSION[$key] = $val;
	}
	public static function get($key){
		if(isset($_SESSION[$key])){
			return $_SESSION[$key];
		}
		else{
			return false;
		}
	}
public static function checkSession(){
	self::init();
	if(self::get('Userlogin')==false){
		self::destroy();
		header("Location:Tuserlogin.php");
		exit;
	}
}
public static function checkSessionPublic(){
	self::init();
	if(self::get('Userlogin')==false){
		self::destroy();
		header("Location:produitlist.php");
		exit;
	}
}
public static function checkLogin(){
	self::init();
	if(self::get('Userlogin')==true){
		header("Location:dashboard.php");
		exit;
	}
}
public static function checkLoginPublic(){
	self::init();
	if(self::get('Userlogin')==true){
		header("Location:produitlist.php");
		exit;
	}
}

public static function destroy(){
	self::init();
	session_destroy();
	header("Location:Tuserlogin.php");
	exit;
  }	
  public static function destroyPublic(){
	self::init();
	session_destroy();
	header("Location:produitlist.php");
	exit;
  }	
}
?>