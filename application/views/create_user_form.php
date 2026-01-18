
<?=validation_errors(); ?>
<?=form_open('user/create')?>
  <!-- Grid -->
  <div class="grid">

	<!-- Markup example 1: input is inside label -->
	<label for="prenom">
	Prénom
	<input type="text" id="prenom" name="firstname" placeholder="Prénom" value="<?=set_value('firstname')?>"required>
	</label>

	<label for="nom">
	 Nom 
	 <input type="text" id="nom" name="name" placeholder="nom" value="<?=set_value('name')?>" required>
	</label>
  </div>
  <!-- Markup example 2: input is after label -->
  <label for="email">Adresse mail</label>
  <input type="email" id="email" name="email" placeholder="Email" value="<?=set_value('email')?>" required>
<div class="grid">
	<label for="password">Password
	<input type="password" id="password" name="password" placeholder="Password" value="<?=set_value('password')?>" required>
</label>
<label for="password">Confirmation password
<input type="password" id="cpassword" name="cpassword" placeholder="Password" value="<?=set_value('cpassword')?>" required>
</label>

</div>
<p class="creation-compte">
	<a href="<?=site_url('user/auth')?>" class="bouton contour">
		<i class="fas fa-user"></i> Retourner à l'authentification
	</a>
</p>
  <!-- Button -->
  <button type="submit">Submit</button>

</form>
