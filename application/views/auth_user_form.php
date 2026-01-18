<?=validation_errors(); ?>
<?php if($this->session->flashdata('error')): ?>
  <div class="erreur-message">
    <?=$this->session->flashdata('error')?>
  </div>
<?php endif; ?>
<?=form_open('user/auth')?>
  <!-- Grid -->
  <div class="grid">
  </div>
  <!-- Markup example 2: input is after label -->
  <label for="email">Adresse mail</label>
  <input type="email" id="email" name="email" placeholder="Email" value="<?=set_value('email')?>" required>
<div class="grid">
	<label for="password">Password
		<input type="password" id="password" name="password" placeholder="Password" value="<?=set_value('password')?>" required>
	</label>

</div>
  <p class="creation-compte">
    <a href="<?=site_url('user/create')?>" class="bouton contour">
      <i class="fas fa-user-plus"></i> Créer un compte
    </a>
  </p>
  <!-- Button -->
  <button type="submit">Submit</button>

</form>