<div class="form-container-3">
    <form action="" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

        <input type="hidden" name="current_step" value="3">
        <input type="hidden" name="all_steps_payload" value="<?php echo base64_encode(json_encode($formData ?? [], JSON_UNESCAPED_UNICODE)); ?>">
        <div class="title-form-3">
            ご注文ありがとうございました
        </div>

        <div style="text-align: center; letter-spacing: 0px">
            <p>ただいま、ご注文の確認メールをお送りさせていただきました。</p>
            <p>代金のお支払に、コンビニ（銀行振込）を選択いただいておりますので、お支払に必要な下記案内をご</p>
            <p>確認の上の上の上</p>
            <p>お支払いただきますようお願い申し上げます。</p>
            <p>コンビニでのお支払いには、下記の番号をお控えいただきコンビニレジにてお支払いいただきますようお願い</p>
            <p>致します。</p>
        </div>

        <div class="hotline-form-3">
            <p>払込番号</p>
            <div style="color: #F58E0B;">9999-999-999</div>
        </div>

        <div style="text-align: center;">
            <p>万一、ご確認メールが届かない場合は、トラブルの可能性もありますので大変お手数ではございますが</p>
            <p>お問い合わせいただくか、お電話にてお問い合わせくださいませ。</p>
            <p>今後ともご愛顧賜りますようよろしくお願い申し上げます。</p>
        </div>

        <div class="pt-50px" style="color: #F58E0B; text-align: center;">
            <p>下記の会員登録をクリックすると今回のお申込み情報を会員とうして登録できます</p>
        </div>

        <button type="submit" class="submit-btn" style="width: 100%">会員登録する<img src="pages/asset/image/right-chevron.png" alt="arrow" class="arrow-icon"></button>

    </form>
</div>
