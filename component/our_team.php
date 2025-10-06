<section class="our-team-container mx-container">
    <span>Our Teams</span>
    <div class="heading-teams">
        <h2>Meet Our Team of
            Professionals</h2>
        <a class="cta-button member-btn-desk custom-btn" href="team.php">All Members</a>
    </div>
    <p>Get to know the dedicated individuals who bring expertise and innovation to every project. Together, we strive to deliver excellence for our clients.
</p>
    <div class="d-flex justify-content-start">
        <a class="member-btn-mob custom-btn" href="team.php">All Members</a>

    </div>
    <hr class="mb-0">
    <div class="hook-box"><img src="assets/images/hooker.svg" alt="" class="hooker-svg"></div>
    <div class="team-list-container" id="team-scroll-container">
        <?php
        // fetch team data from db
        $sql = "SELECT * FROM team";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="member-box">
                    <img src="<?= htmlspecialchars(str_replace('../', '', $row['member_img'])) ?>"
                        alt="<?= htmlspecialchars($row['img_alt']) ?>">
                    <div class="team-degination">
                        <h4 class="team-name"><?= htmlspecialchars($row['member_name']) ?></h4>
                        <h5 class="team-position"><?= htmlspecialchars($row['member_designation']) ?></h5>
                    </div>
                </div>
                <?php
            }
        }

        ?>
    </div>
</section>