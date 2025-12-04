<!-------------------------------------------TOP HEADER--------------------------------------------->
    <section id="header">
        <header>
            <div id="hamburger">
                <button onclick="dashboard_dropDown_menu()"><svg viewBox="0 0 32 32"><path d="M4,10h24c1.104,0,2-0.896,2-2s-0.896-2-2-2H4C2.896,6,2,6.896,2,8S2.896,10,4,10z M28,14H4c-1.104,0-2,0.896-2,2  s0.896,2,2,2h24c1.104,0,2-0.896,2-2S29.104,14,28,14z M28,22H4c-1.104,0-2,0.896-2,2s0.896,2,2,2h24c1.104,0,2-0.896,2-2  S29.104,22,28,22z"/></svg></button>
            </div>
            <div id="header_left">
                <div>
                    <img loading="eager" src="./img/logo_and_header/ExpenseMarshal Logo (white).png" alt="COMPANY LOGO">
                </div>
                <nav>
                    <ul>
                        <li><a class="h_dashboard"><?php echo($_SESSION['current']); ?></a></li>
                    </ul>
                </nav>
            </div>
            <div id="header_right">
                <a class="h_dashboard" id="movingMaster"><div id="movingText">Welcome: <i><?php echo $_SESSION['user_data']['name']?></i></div></a>
                <div>
                    <a href="./dashboard_settings.php"><div title="Account Settings">
                        <button><svg viewBox="0 0 60.671 60.671">
                            <g>
                                <ellipse cx="30.336" cy="12.097" rx="11.997" ry="12.097"/>
                                <path d="M35.64,30.079H25.031c-7.021,0-12.714,5.739-12.714,12.821v17.771h36.037V42.9C48.354,35.818,42.661,30.079,35.64,30.079z" />
                            </g>
                        </svg></button>
                    </div></a>
                </div>
            </div>
        </header>
    </section>

    <section id="alert" 
    <?php 
        if(!isset($_SESSION['MESSAGE'])){
            echo('class="noAlert"');
        }
    ?>>
        <div>
            <h3><?php if(isset($_SESSION['MESSAGE'])) {echo($_SESSION['MESSAGE']);} ?></h3>
        </div>
    </section>
    <?php
    unset($_SESSION['MESSAGE']);
    ?>