<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
      <!--begin::Brand Link-->
      <a href="{{ url('/') }}" class="brand-link">
        <!--begin::Brand Image-->
        <img
          src="{{ asset('images/logo.png') }}"
          alt="Athena Apps Logo"
          class="brand-image"
        />
        <!--end::Brand Image-->
        <!--begin::Brand Text-->
        <span class="brand-text fw-light">Athena Apps</span>
        <!--end::Brand Text-->
      </a>
      <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <!-- Docs CTA -->

        <!--begin::Sidebar Menu-->
        <ul
          class="nav sidebar-menu flex-column"
          data-lte-toggle="treeview"
          role="navigation"
          aria-label="Main navigation"
          data-accordion="false"
          id="navigation"
        >
          <li class="nav-item {{ Request::is('dashboard*') || Request::is('servicecalls*') || Request::is('externalcase*') || Request::is('inventory*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('dashboard*') || Request::is('servicecalls*') || Request::is('externalcase*') || Request::is('inventory*') ? 'active' : '' }}">
              <i class="nav-icon bi bi-speedometer"></i>
              <p>
                Artemis Data
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                <a href="{{ url('dashboard') }}" class="nav-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                  <i class="bi bi-house-door-fill"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('servicecalls') }}" class="nav-link {{ Request::is('servicecalls*') ? 'active' : '' }}">
                  <i class="bi bi-telephone-outbound-fill"></i>
                  <p>Service Call</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('externalcase') }}" class="nav-link {{ Request::is('externalcase*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-tools"></i>
                  <p>External Case</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('inventory') }}" class="nav-link {{ Request::is('inventory*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-pc-display"></i>
                  <p>Inventory</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ url('generate/theme') }}" class="nav-link {{ Request::is('generate/theme*') ? 'active' : '' }}">
              <i class="nav-icon bi bi-palette"></i>
              <p>Theme Generate</p>
            </a>
          </li>
          <li class="nav-item {{ Request::is('widgets*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('widgets*') ? 'active' : '' }}">
              <i class="nav-icon bi bi-box-seam-fill"></i>
              <p>
                Widgets
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('widgets/small-box') }}" class="nav-link {{ Request::is('widgets/small-box*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Small Box</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('widgets/info-box') }}" class="nav-link {{ Request::is('widgets/info-box*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>info Box</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('widgets/cards') }}" class="nav-link {{ Request::is('widgets/cards*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Cards</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item {{ Request::is('layout*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('layout*') ? 'active' : '' }}">
          <li class="nav-item {{ Request::is('layout*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ Request::is('layout*') ? 'active' : '' }}">
              <i class="nav-icon bi bi-clipboard-fill"></i>
              <p>
                Layout Options
                <span class="nav-badge badge text-bg-secondary me-3">7</span>
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('layout/unfixed-sidebar') }}" class="nav-link {{ Request::is('layout/unfixed-sidebar*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Default Sidebar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('layout/fixed-sidebar') }}" class="nav-link {{ Request::is('layout/fixed-sidebar*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Fixed Sidebar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('layout/fixed-header') }}" class="nav-link {{ Request::is('layout/fixed-header*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Fixed Header</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('layout/fixed-footer') }}" class="nav-link {{ Request::is('layout/fixed-footer*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Fixed Footer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('layout/fixed-complete') }}" class="nav-link {{ Request::is('layout/fixed-complete*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Fixed Complete</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./layout/layout-custom-area.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Layout <small>+ Custom Area </small></p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./layout/sidebar-mini.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Sidebar Mini</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./layout/collapsed-sidebar.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Sidebar Mini <small>+ Collapsed</small></p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./layout/collapsed-sidebar-without-hover.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Sidebar Mini <small>+ Collapsed + No Hover</small></p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./layout/logo-switch.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Sidebar Mini <small>+ Logo Switch</small></p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./layout/layout-rtl.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Layout RTL</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-tree-fill"></i>
              <p>
                UI Elements
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./UI/general.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>General</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./UI/icons.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Icons</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./UI/timeline.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Timeline</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-envelope"></i>
              <p>
                Mailbox
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./mailbox/inbox.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Inbox</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./mailbox/read.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Read Message</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./mailbox/compose.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Compose</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-pencil-square"></i>
              <p>
                Forms
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./forms/elements.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Elements</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./forms/layout.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Layout</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./forms/validation.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Validation</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./forms/wizard.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Wizard</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-table"></i>
              <p>
                Tables
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./tables/simple.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Simple Tables</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./tables/data.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Data Tables</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-header">PAGES</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-file-earmark-text"></i>
              <p>
                Pages
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./pages/profile.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Profile</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/settings.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Settings</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/invoice.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Invoice</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/calendar.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Calendar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/kanban.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Kanban</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/chat.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Chat</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/file-manager.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>File Manager</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/projects.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Projects</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/pricing.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Pricing</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./pages/faq.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>FAQ</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>
                    Error
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./pages/404.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>404</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./pages/500.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>500</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./pages/maintenance.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Maintenance</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </li>

          <li class="nav-header">EXAMPLES</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-box-arrow-in-right"></i>
              <p>
                Auth
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-arrow-in-right"></i>
                  <p>
                    Version 1
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./examples/login.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Login</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./examples/register.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Register</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-arrow-in-right"></i>
                  <p>
                    Version 2
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./examples/login-v2.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Login</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./examples/register-v2.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Register</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="./examples/lockscreen.html" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Lockscreen</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-header">MULTI LEVEL EXAMPLE</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-circle-fill"></i>
              <p>Level 1</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-circle-fill"></i>
              <p>
                Level 1
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Level 2</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>
                    Level 2
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-record-circle-fill"></i>
                      <p>Level 3</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-record-circle-fill"></i>
                      <p>Level 3</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-record-circle-fill"></i>
                      <p>Level 3</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Level 2</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-circle-fill"></i>
              <p>Level 1</p>
            </a>
          </li>

          <li class="nav-header">LABELS</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-circle text-danger"></i>
              <p class="text">Important</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-circle text-warning"></i>
              <p>Warning</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-circle text-info"></i>
              <p>Informational</p>
            </a>
          </li>
        </ul>
        <!--end::Sidebar Menu-->
      </nav>
    </div>
    <!--end::Sidebar Wrapper-->
  </aside>

  <!--end::Sidebar-->
