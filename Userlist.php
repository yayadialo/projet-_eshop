<?php include 'inc/header.php'; ?>
<?php include 'inc/sidebar.php'; ?>
<?php
include_once('../Lib/database.php');
include_once('../Lib/session.php'); ?>
<?php
include_once('../Classes/User.php');
$us = new User();

// Traitement suppression si demandé via GET
if (isset($_GET['delid'])) {
	$delid = preg_replace('/[^0-9]/', '', $_GET['delid']);
	$deluser = $us->deluserById($delid);
}
?>
<div class="main-content">

	<div class="page-content">
		<div class="container-fluid">

			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<div class="page-title">
							<h4 class="mb-0 font-size-18">Utilisateurs</h4>
							<ol class="breadcrumb">
								<!-- <li class="breadcrumb-item"><a href="javascript: void(0);">
								SENELEC
									</a></li> -->
								<li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
								<li class="breadcrumb-item">Liste</li>
							</ol>
						</div>


					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="page-content-wrapper">

				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-body">

								<h4 class="card-title">Liste des utilisateurs</h4>
								<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
									<thead>
										<tr>

											<th>Username </th>

											<th>Email</th>
											<th>Role</th>
											<?php if (Session::get('profil') == 1) { ?> <th>Action</th><?php } ?>

										</tr>
									</thead>
									<tbody>
										<?php $getus = $us->getAlluser();
										if ($getus) {
											foreach ($getus as $i) { ?>
												<tr>
													<td><?php echo $i['username']; ?></td>
													<td><?php echo $i['email']; ?></td>
													<td><?php echo $i['libelle']; ?></td>
													<?php if (Session::get('profil') == 1) { ?>
														<td>
															<a href="UserDetail.php?usid=<?php echo $i['id'] ?>" style="text-decoration: none;">
																<button class="btn btn-info waves-effect waves-light" style="margin-right: 5px;">
																	<i class="bx bx-show"></i> Voir le profil
																</button>
															</a>
															<a href="Useredit.php?usid=<?php echo $i['id'] ?>" style="text-decoration: none;">
																<button class="btn btn-warning waves-effect waves-light" style="margin-right: 5px;">
																	<i class="bx bx-edit"></i> Éditer
																</button>
															</a>
															<button type="button" class="btn btn-danger waves-effect waves-light btn-delete" data-id="<?php echo $i['id']; ?>" data-username="<?php echo htmlspecialchars($i['username']); ?>">
																<i class="bx bx-trash"></i> Supprimer
															</button>
														</td>
													<?php } ?>
												</tr>

											<?php } ?>
									</tbody>
								<?php } ?>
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

</div><?php include 'inc/footer.php'; ?>

<!-- Modal de confirmation suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<p>Voulez-vous vraiment supprimer l'utilisateur <strong id="deleteUserInfo"></strong> ?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				<button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
			</div>
		</div>
	</div>
</div>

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

<!-- Custom scripts (après les libs jQuery et Bootstrap) -->
<script>
	// Ouverture du modal de confirmation de suppression
	$('body').delegate('.btn-delete', 'click', function(event) {
		event.preventDefault();
		var id = $(this).data('id');
		var username = $(this).data('username');
		$('#deleteUserInfo').text(username);
		$('#confirmDeleteBtn').data('id', id);
		$('#deleteModal').modal('show');
	});

	// Confirmation de suppression
	$('body').delegate('#confirmDeleteBtn', 'click', function(event) {
		var id = $(this).data('id');
		window.location.href = 'Userlist.php?delid=' + id;
	});
</script>