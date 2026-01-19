<form role="search"
      method="get"
      class="search-form"
      action="<?php echo esc_url(home_url('/')); ?>">

  <div class="form-group">
    <span class="icon fa fa-search"></span>

    <input type="search"
           class="form-control"
           placeholder="Search..."
           value="<?php echo get_search_query(); ?>"
           name="s">
  </div>

</form>
