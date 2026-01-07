<?php include_once('../Config/config.php');
include_once('../Lib/database.php');
//include_once('../Helpers/Format.php');

//$hel = new Format();
class Format
{
	private $db;
	public function  __construct()
	{
		$this->db = Database::getInstance();
	}
	public function formatDate($date)
	{
		return date('F j, Y, g:i a', strtotime($date));
	}
	public function textShorten($text, $limit = 400)
	{
		$text = $text . " ";
		$text = substr($text, 0, $limit);
		$text = substr($text, 0, strrpos($text, ' '));
		return $text;
	}
	public function validation($data)
	{
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}
	public function title()
	{
		$path = $_SERVER['SCRIPT_FILENAME'];
		$title = basename($path, '.php');
		if ($title == 'index') {
			$title = 'home';
		} elseif ($title == 'contact') {
			$title = 'contact';
		}
		return $title = ucfirst($title);
	}

	function getCodeForm($LibelleDir, $LibelleMod)
	{
		$date = date("md");
		$times = date("hm");
		$date;
		$pre = substr($LibelleDir, 0, 2);
		$un = strtoupper($pre);
		$deux = strtoupper(substr($LibelleMod, 0, 2));
		$code = $un . $deux . $date;
		return $code;
	}

	function test_input($data)
	{
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}

	function getDateFrancais($date)
	{

		$l = array();
		foreach (explode('-', $date) as $e) {
			array_push($l, $e);  // et l'ajout dans le tableau $listDestinaire
		}

		$year = "";
		$month = "";
		$day = "";
		foreach ($l as $i => $val) {

			if ($i == 0) {
				$year = $val;
			}
			if ($i == 1) {
				$month = $val;
			}
			if ($i == 2) {
				$day = $val;
			}
		}
		$dateFrancais = $day . "-" . $month . "-" . $year;

		return $dateFrancais;
	}

	function getMaxId($classe)
	{
		$req = $this->db->query("SELECT Max(Id) as Idd from $classe");
		$res = $req->fetch();
		$ret = $res['Idd'];
		return $ret + 1;
	}
	function getCountMax($var)
	{
		$req = $this->db->query("SELECT COUNT(*)  from $var");
		$req->execute();
		$count = $req->fetchColumn();
		
		return $count;
	}
	function getNameDateToFr($namedate)
	{
		if ($namedate == "January")
			return "Janvier";
		if ($namedate == "February")
			return "Févirier";
		if ($namedate == "March")
			return "Mars";
		if ($namedate == "April")
			return "Avril";
		if ($namedate == "May")
			return "Mai";
		if ($namedate == "June")
			return "Juin";
		if ($namedate == "July")
			return "Juillet";
		if ($namedate == "August")
			return "Août";
		if ($namedate == "September")
			return "Septembre";
		if ($namedate == "October")
			return "Octobre";
		if ($namedate == "November")
			return "Novembre";
		if ($namedate == "december")
			return "Décembre";
		else
			"rien";
	}

	function generateRandomString($length = 10) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

}


?>