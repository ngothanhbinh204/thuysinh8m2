<?php

/**
 * Woo - Add Banking
 */

add_filter('woocommerce_bacs_accounts', '__return_false');

add_action('woocommerce_email_before_order_table', 'devvn_email_instructions', 10, 3);
function devvn_email_instructions($order, $sent_to_admin, $plain_text = false)
{

	if (!$sent_to_admin && 'bacs' === $order->get_payment_method() && $order->has_status('on-hold')) {
		devvn_bank_details($order->get_id());
	}
}

add_action('woocommerce_thankyou_bacs', 'devvn_thankyou_page');
function devvn_thankyou_page($order_id)
{
	devvn_bank_details($order_id);
}

function devvn_bank_details($order_id = '')
{
	$bacs_accounts = get_option('woocommerce_bacs_accounts');
	if (!empty($bacs_accounts)) {
		ob_start();
		echo '<table style=" border: 1px solid #ddd; border-collapse: collapse; width: 100%; margin-bottom:1.2rem;">';
?>
		<tr>
			<td colspan="2" style="border: 1px solid #eaeaea;padding: 6px 10px;"><strong><?php _e('Thông tin chuyển khoản', 'canhcamtheme') ?></strong></td>
		</tr>
		<?php
		foreach ($bacs_accounts as $bacs_account) {
			$bacs_account = (object) $bacs_account;
			$account_name = $bacs_account->account_name;
			$bank_name = $bacs_account->bank_name;
			$stk = $bacs_account->account_number;
			$icon = $bacs_account->iban;
		?>
			<tr>
				<td style="width: 200px;border: 1px solid #eaeaea;padding: 6px 10px;"><?php if ($icon) : ?><img src="<?php echo $icon; ?>" alt="" /><?php endif; ?></td>
				<td style="border: 1px solid #eaeaea;padding: 6px 10px;">
					<strong><?php _e('Account Number','canhcamthem') ?>:</strong> <?php echo $stk; ?><br>
					<strong><?php _e('Account Name','canhcamthem') ?>:</strong> <?php echo $account_name; ?><br>
					<strong><?php _e('Bank Name','canhcamthem') ?>:</strong> <?php echo $bank_name; ?><br>
					<strong><?php _e('Content transfer','canhcamthem') ?>:</strong> DH<?php echo $order_id; ?>
				</td>
			</tr>
<?php
		}
		echo '</table>';
		echo ob_get_clean();;
	}
}

/**
 * Woo - Add function banking
 */


add_action('woocommerce_email_before_order_table', 'devvn_woocommerce_email_before_order_table', 5);
add_action('woocommerce_thankyou_bacs', 'devvn_woocommerce_email_before_order_table', 5);
function devvn_woocommerce_email_before_order_table($order)
{
	if (is_numeric($order)) $order = wc_get_order($order);
	if ( $order->get_payment_method() == 'bacs' ) {
	echo '<p style="color:#3e3c3c;font-size:14px;border:1px dashed #ff0000;padding:5px;background:#fffdf3;line-height:20px;margin-bottom:1.2rem;">
	<strong style="color:red;">' . esc_html__( 'Lưu ý:', 'canhcamtheme' ) . '</strong> 
	' . esc_html__( 'Vui lòng kiểm tra lại thông tin sản phẩm của bạn sau khi chuyển khoản!', 'canhcamtheme' ) . '
	</p>';
}
}

?>