 <aside id="sidebar">

        <div class="logo">
            CI Admin
        </div>

        <ul class="sidebar-menu">

           <li>
                <a href="<?php echo base_url('dashboard'); ?>"
                class="<?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
                    <i class='bx bxs-dashboard'></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="<?php echo base_url('blog/'); ?>"
                class="<?= ($this->uri->segment(1) == 'blog') ? 'active' : '' ?>">
                    <i class='bx bx-news'></i>
                    Blogs
                </a>
            </li>

             

            <li>
                <a href="<?php echo base_url("auth/logout"); ?>">
                    <i class='bx bx-log-out'></i>
                    Logout
                </a>
            </li>

        </ul>

    </aside>