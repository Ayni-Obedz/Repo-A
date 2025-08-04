<div class="row">
    <form action="#" class="col-md-12 registerForm">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="" class="form-label">First name</label>
                    <input name="firstName" type="text" placeholder="Enter your first name" class="form-control" id="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="" class="form-label">Last name</label>
                    <input name="lastName" type="text" placeholder="Enter your last name" class="form-control" id="" />
                </div>
            </div>
        </div>
        <!--  -->

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="" class="form-label">Email address</label>
                    <input name="email" type="text" placeholder="Enter your email address" class="form-control" id="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="" class="form-label">Phone number</label>
                    <input name="phone" type="text" placeholder="Enter your phone number" class="form-control" id="" />
                </div>
            </div>
        </div>
        <!--  -->

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                    <input name="address" type="text" placeholder="Enter your address" class="form-control" id="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="" class="form-label">Country</label>
                    <select name="country" class="form-select" aria-label="Default select example">
                        <option value="">Country*</option>
	                    <?php get_template_part("partials/country-options") ?>
                    </select>
                </div>
            </div>
        </div>
        <!--  -->

        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="" class="form-label">Project</label>
                    <select name="development" class="form-select" aria-label="Default select example">
                        <option>Venice</option>
                        <option>Silverspring</option>
                        <option>Bridgewater</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="" class="form-label">Plot Size</label>
                    <input name="size" type="text" placeholder="Plot Size" class="form-control" />      
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="" class="form-label">Number of plot</label>
                    <select name="plots" class="form-select" aria-label="Default select example">
                        <option value="">Number of Plots</option>
                        <?php for($i=1;$i<=10;$i++) {?>
                            <option><?php echo $i;?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
        <!--  -->

        <div class="row">
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="" class="form-label">Where did you hear about us</label>
                    <select name="heard" class="form-select" aria-label="Default select example">    
                        <option>--</option>  
                        <option>Social Media</option>
                        <option>Website</option>
                        <option>PropertyPro.ng</option>
                        <option>Google ads</option>
                    </select>
                </div>
            </div>
        </div>
        <!--  -->

        <div class="mb-3">
            <label for="" class="form-label">Comments</label>
            <textarea name="comments" class="form-control" placeholder="Enter comments" id="" rows="3"></textarea>
        </div>

        <div class="check-boxes">
            <p>
                If you would like to receive exclusive news and offers from Homeland Dev. Co, <br />
                please select your preferred method of communication below:
            </p>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="Email" name="communicate1" value="Email" />
                <label class="form-check-label" for="Email">Email</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="Sms" name="communicate2" value="Sms" />
                <label class="form-check-label" for="Sms">Sms</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="Phone" name="communicate3" value="Phone" />
                <label class="form-check-label" for="Phone">Phone</label>
            </div>
        </div>
        <!--  -->

        <div class="submit-btn">
            <button type="button" class="green-btn registerBtn" name="button">Submit</button>
        </div>
    </form>
</div>