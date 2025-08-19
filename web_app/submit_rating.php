<?php
//submit_rating.php
$connect = new PDO("mysql:host=localhost;dbname=googleplaybooks", "root", "");

if(isset($_POST["rating_data"]))
{
	$data = array(
	':pengguna_id'	=>	$_POST["pengguna_id"],
	':buku_id'		=>	$_POST["buku_id"],
	':rating'		=>	$_POST["rating_data"],
	':komentar'		=>	$_POST["komentar"],
	':tanggal'		=>	time()
	);

	/* query insert review */
	$query = "INSERT INTO review (pengguna_id, buku_id, rating, komentar, tanggal) VALUES (:pengguna_id, :buku_id, :rating, :komentar, :tanggal)";

	$statement = $connect->prepare($query);

	$statement->execute($data);

	echo "Your Review & Rating Successfully Submitted";
	

}

if(isset($_POST["action"]))
{
	$average_rating = 0;
	$total_review = 0;
	$five_star_review = 0;
	$four_star_review = 0;
	$three_star_review = 0;
	$two_star_review = 0;
	$one_star_review = 0;
	$total_rating = 0;
	$review_content = array();
	$id = $_POST["buku_id"];

	/* query menampilkan komentar dan rating */
	$query = "SELECT review.pengguna_id, review.buku_id, review.rating, review.komentar, review.tanggal, pengguna.username FROM review 
	INNER JOIN pengguna ON review.pengguna_id = pengguna.id WHERE review.buku_id = ".$id." ORDER BY review.id DESC";


	$result = $connect->query($query, PDO::FETCH_ASSOC);

	foreach($result as $row)
	{
		$review_content[] = array(
			'pengguna_id'	=>	$row["username"],
			'buku_id'		=>	$row["buku_id"],
			'komentar'	    =>	$row["komentar"],
			'rating'		=>	$row["rating"],
			'tanggal'		=>	date('l jS, F Y h:i:s A', $row["tanggal"])
		);

		if($row["rating"] == '5')
		{
			$five_star_review++;
		}

		if($row["rating"] == '4')
		{
			$four_star_review++;
		}

		if($row["rating"] == '3')
		{
			$three_star_review++;
		}

		if($row["rating"] == '2')
		{
			$two_star_review++;
		}

		if($row["rating"] == '1')
		{
			$one_star_review++;
		}

		$total_review++;

		$total_rating = $total_rating + $row["rating"];

	}

	$average_rating = $total_rating / $total_review;

	$output = array(
		'average_rating'	=>	number_format($average_rating, 1),
		'total_review'		=>	$total_review,
		'five_star_review'	=>	$five_star_review,
		'four_star_review'	=>	$four_star_review,
		'three_star_review'	=>	$three_star_review,
		'two_star_review'	=>	$two_star_review,
		'one_star_review'	=>	$one_star_review,
		'review_data'		=>	$review_content
	);

	echo json_encode($output);

}

?>