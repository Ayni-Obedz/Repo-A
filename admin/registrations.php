<?php
$all = \Homeland\Registration::orderBy('created_at', 'desc')
                             ->get();
?>
<h2>Registrations</h2>
<table class="wp-list-table widefat fixed striped pages">
    <thead>
    <tr>
        <td>Name</td>
        <td>Email</td>
        <td>Phone</td>
        <td>Address</td>
        <td>Plot Size</td>
        <td>Development</td>
        <td>Source</td>
        <td>No of Plots</td>
        <td>Comments</td>
        <td>Date</td>
        <td>Through</td>
    </tr>
    </thead>
    <tbody id="the-list">
	<?php foreach ($all as $reg) { ?>
        <tr>
            <td><?php echo $reg->firstName; ?> <?php echo $reg->lastName; ?></td>
            <td><?php echo $reg->email; ?></td>
            <td><?php echo $reg->phone; ?></td>
            <td><?php echo $reg->address .", ". $reg->country; ?></td>
            <td><?php echo $reg->size; ?></td>
            <td><?php echo $reg->development; ?></td>
            <td><?php echo $reg->heard; ?></td>
            <td><?php echo $reg->plots; ?></td>
            <td><?php echo $reg->comments; ?></td>
            <td><?php echo $reg->created_at; ?></td>
            <td><?php echo $reg->communicate; ?></td>
        </tr>
	<?php } ?>
    </tbody>
</table>