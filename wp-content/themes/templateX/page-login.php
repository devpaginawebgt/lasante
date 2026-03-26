<?php 
/**
 * The template for displaying all single posts
 * Template Name: Login
 */
get_header('login');
?>
<style>
  html,
body {
  height: 100%;
}
body {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-align: center;
  align-items: center;
  padding-top: 40px;
  padding-bottom: 40px;
  background-color: #f5f5f5;
}
.form-signin {
  width: 100%;
  max-width: 330px;
  padding: 15px;
  margin: auto;
  background: #fff;
    border-radius: 5px;
}
.form-signin .checkbox {
  font-weight: 400;
}
.form-signin .form-control {
  position: relative;
  box-sizing: border-box;
  height: auto;
  padding: 10px;
  font-size: 16px;
}
.form-signin .form-control:focus {
  z-index: 2;
}
.form-signin input[type="email"] {
  margin-bottom: -1px;
  border-bottom-right-radius: 0;
  border-bottom-left-radius: 0;
  margin-bottom: 8px;
}
.form-signin input[type="password"] {
  margin-bottom: 10px;
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
body{
  text-align: center;
}
</style>
<?php
  if(is_user_logged_in()){
    $user = new WP_User(get_current_user_id());
    if($user->roles[0]=='admin'){
      $redireccionarID=64;
    }elseif ($user->roles[0]=='dependiente') {
      $redireccionarID=86;
    }elseif ($user->roles[0]=='admin_dependientes') {
      $redireccionarID=101;
    }
?>
  <div class="form-signin">
    <h1>Ya estas registrado</h1>
    <a class="btn btn-primary btn-lg" href="<?php echo get_permalink($redireccionarID) ?>">PANEL ADMINISTRATIVO</a>
  </div>
<?php 
  }else{
?>
<form id="login-form" class="form-signin">
  <?php wp_nonce_field(get_permalink()); ?>
    <img class="mb-4" src="<?php bloginfo('template_directory');?>/images/logo_mas_salud.png" alt="" width="250">
    <h1 class="h3 mb-3 font-weight-normal">Ingreso al sistema de canje</h1>
    <label for="inputEmail" class="sr-only">Email address</label> 
    <input type="text" id="inputEmail" class="form-control" placeholder="Usuario o correo electrónicos" required="" autofocus="" name="usuario">
    <label for="inputPassword" class="sr-only">Contraseña </label>
    <input type="password" id="inputPassword" class="form-control" placeholder="Contraseña" required="" name="pass">
    <div class="checkbox mb-3">
    </div>
    <button class="btn btn-lg btn-primary btn-block" type="submit">Ingresa</button>
    <p class="mt-5 mb-3 text-muted">©2021</p>
</form>
<?php } ?>
<?php get_footer('login'); ?>
