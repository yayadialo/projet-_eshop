<?php include 'inc/header.php'; ?>
<?php include 'inc/sidebar.php'; ?>
<?php
include_once '../Classes/Profil.php';
$pro = new Profil();

?>
<div class="main-content">

	<div class="page-content">
		<div class="container-fluid">

			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<div class="page-title">
							<h4 class="mb-0 font-size-18">Profils</h4>
							<ol class="breadcrumb">
								<!-- <li class="breadcrumb-item"><a href="javascript: void(0);">
										SENELEC
									</a></li> -->
								<li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
								<li class="breadcrumb-item ">Liste</li>
							</ol>
						</div>
					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="page-content-wrapper">
				<?php if (isset($delpro)) {
					echo $delpro;
				} ?>

				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-body">


								<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

									<thead>
										<tr>
											<th>No Série </th>
											<th>Libelle profil </th>

											<?php if (Session::get('profil') == 1 || Session::get('Profil') == 3) {
											?>
												<th>Action </th>
											<?php } ?>

										</tr>
									</thead>

									<tbody>

										<?php
										$getmod = $pro->getAllprofil();
										if ($getmod) {
											$ii = 1;
											foreach ($getmod as $i) { ?>

												<tr>
													<td> <?php echo $ii++; ?> </td>
													<td> <?php echo $i['libelle']; ?> </td>
													<?php if (Session::get('profil') == 1 ||  Session::get('profil') == 3) { ?>
														<td>
															<a href="Profiledit.php?proid=<?php echo $i['id'] ?>">
																<button type="button" class="btn waves-effect waves-light">

																	Editer
																</button></a>
															

														</td>
													<?php } ?>
												</tr>

										<?php }
										}
										?>
									</tbody>

								</table>
							</div>
						</div>
					</div>
					<!-- end col -->
				</div>
			</div>
			<!-- end page content-->

		</div> <!-- container-fluid -->

	</div> <!-- content -->

</div>
<?php include 'inc/footer.php'; ?>
<script>
	$("body").delegate("#activer", "click", function(event) {
		// alert("hello world")
		event.preventDefault();
		var activer = $(this).attr('data-id');

		$.ajax({
			url: "Profillist.php",
			method: "POST",
			data: {
				activer: activer
			},
			success: function(data) {
				window.location.reload();
			}

		})

	})

	$("body").delegate("#desactiver", "click", function(event) {

		event.preventDefault();
		var desactiver = $(this).attr('data-id');
		$.ajax({

			url: "Profillist.php",
			method: "POST",
			data: {
				desactiver: desactiver
			},
			success: function(data) {
				window.location.reload();

			}

		})
		// alert("hello world");

	})
</script>



<!-- Required datatable js -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

<!-- Responsive examples -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<!-- Buttons examples -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jszip/jszip.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<!-- Datatable init js -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/datatables.init.js"></script>




<!-- Responsive examples -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>