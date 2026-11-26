<?php

$current_user = wp_get_current_user();
$user_email   = $current_user->user_email;
$tokens       = get_option( CONTENTSHAKE_API_KEY_OPTION, array() );

if ( array_key_exists( $user_email, $tokens ) ) {
    $user_token = $tokens[$user_email];
} else {
    $accepting = get_option( CONTENTSHAKE_API_KEY_ACCEPTING_OPTION, array() );
    if ( ! array_key_exists( $user_email, $accepting ) ) {
        $user_token = bin2hex( openssl_random_pseudo_bytes( 16 ) );
        $accepting[$user_email] = $user_token;
        update_option( CONTENTSHAKE_API_KEY_ACCEPTING_OPTION, $accepting );
    } else {
        $user_token = $accepting[$user_email];
    }
}

?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');

body {
    width: 100%;
    line-height: 1.5em;
}

#wpwrap {
    background-image: url("<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/bg.svg'); ?>"),
        linear-gradient(180deg, #DCEEEB 0%, #E8E1FF 75%, #FFF 100%);
    background-position: 0 calc(100% + 40px), 0 0;
    background-size: 8px 156px, cover;
    background-repeat: repeat-x;
}

#footer-thankyou, #footer-upgrade {
    display: inline-block;
    padding: 4px 6px;
    border-radius: 4px;
    background: #EBDDFF;
    &, & a {
        color: #00132497;
        font-weight: normal;
    }
}

.cs-settings-secondary {
    font-size: 14px;
    color: #00132497;
}

.cs-settings {
    padding: 64px;
    display: flex;
    gap: 64px;
    font-family: Inter, Roboto, Ubuntu, sans-serif;
}

.cs-settings__image-col {
    display: none;
    align-self: center;

    @media (min-width: 1024px) {
        display: block;
    }
}

.cs-settings__title {
    font-size: 40px;
    font-family: Verdana, Geneva, Tahoma, sans-serif;
    font-style: normal;
    font-weight: 700;
    line-height: 117%;
    color: #000000;
}

.cs-settings-subtitle {
    font-size: 16px;
    line-height: 24px;
}

.cs-settings-card {
    border-radius: 24px;
    background: #ffffff80;
    padding: 24px;
}

.cs-settings-item {
    display: flex;

    & + & {
        margin-top: 24px;
    }
}

.cs-settings-item-marker {
    margin-right: 12px;
    display: flex;
    height: 24px;
    width: 24px;
    border-radius: 50%;
    background: #DCEEEB;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: bold;
    line-height: 1;
    flex-shrink: 0;
}

.cs-settings-item-title {
    margin-top: 2px;
    font-size: 14px;
    font-weight: bold;
}

.cs-settings-item-subtitle {
    margin-top: 8px;
}

.cs-settings__token {
    display: flex;
    gap: 12px;
}

.cs-settings__footer {
    display: flex;
    gap: 8px;
    align-items: center;
    font-size: 14px;
}

.cs-settings__manual-link {
    margin-left: 12px;
    color: #001324;
    text-decoration: none;

    &:hover, &:active {
        color: #001324;

        u {
            text-decoration-color: #001324;
        }
    }

    u {
        text-decoration: underline;
        text-decoration-color: #CAD2D8;
        text-underline-offset: 3px;
    }
}

.cs-settings .cs-settings__input {
    padding: 4px 12px;
    border-radius: 6px;
    border: 1px solid #002B462d;
    font-family: monospace;
    font-size: 14px;
}

.cs-settings__btn {
    padding: 0 12px;
    border-radius: 6px;
    border: none;
    color: #FFFFFF;
    background-color: #191D21;
    font-family: Verdana, Geneva, Tahoma, sans-serif;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    min-width: 100px;
    align-items: center;
    justify-content: center;
    gap: 8px;

    &:hover {
        background-color: #2e3439;
    }

    &:before {
        content: "";
        width: 16px;
        height: 16px;
        background: url("<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/icon-copy.svg'); ?>") center center no-repeat;
    }

    &.copied:before {
        background-image: url("<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/icon-check.svg'); ?>");
    }
}

.cs-settings__semrush-link {
    margin-top: 12px;
    display: inline-block;
    border-radius: 6px;
    box-shadow: none;
    padding: 6px 12px;
    text-decoration: none;
    background: #C18DFF;
    color: #211b1d;

    &:hover, &:active {
        background: #bb84ff;
        color: #211b1d;
    }
}

</style>

<div class="cs-settings">
    <div class="cs-settings__col">
        <img alt="Semrush (An Adobe company)" src="<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/logo.png'); ?>" srcset="<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/logo@2x.png'); ?> 2x, <?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/logo@3x.png'); ?> 3x" />
        <div class="cs-settings__title" style="margin-top: 24px;">
            <?php _e( 'Get found in search and AI answers', 'contentshake' ); ?>
        </div>
        <div class="cs-settings-secondary cs-settings-subtitle" style="margin-top: 8px;">
            <?php _e( 'Plan, write, and optimize content in Semrush, then publish it to this site in one step.', 'contentshake' ); ?>
        </div>
        <div class="cs-settings-card" style="margin-top: 24px;">
            <div class="cs-settings-item">
                <span class="cs-settings-item-marker">1</span>
                <div>
                    <div class="cs-settings-item-title">
                        <?php _e( 'Copy your token', 'contentshake' ); ?>
                    </div>
                    <div class="cs-settings__token" style="margin-top: 12px;">
                        <input type="text" id="<?php echo esc_attr(CONTENTSHAKE_TOKEN_INPUT_ID); ?>" class="cs-settings__input" size="<?php echo esc_attr(strlen($user_token)); ?>" value="<?php echo esc_attr($user_token); ?>" readonly onclick="this.select()">
                        <button type="button" id="<?php echo esc_attr(CONTENTSHAKE_COPY_BUTTON_ID); ?>" class="cs-settings__btn"
                            data-copied="<?php echo esc_attr(__('Copied', 'contentshake')); ?>"
                            data-failed="<?php echo esc_attr(__('Press Ctrl/Cmd+C', 'contentshake')); ?>"
                        >
                            <?php _e( 'Copy', 'contentshake' ); ?>
                        </button>
                    </div>
                </div>
            </div>
            <div class="cs-settings-item">
                <span class="cs-settings-item-marker">2</span>
                <div>
                    <div class="cs-settings-item-title">
                        <?php _e( 'Paste the token to Semrush', 'contentshake' ); ?>
                    </div>
                    <div class="cs-settings-secondary cs-settings-item-subtitle">
                        <?php _e( 'Go to the Semrush content tool and connect the WordPress plugin.', 'contentshake' ); ?>
                    </div>
                    <a class="cs-settings__semrush-link" href="https://www.semrush.com" target="_blank">Go to Semrush</a>
                </div>
            </div>
            <div class="cs-settings-item">
                <span class="cs-settings-item-marker">3</span>
                <div>
                    <div class="cs-settings-item-title">
                        <?php _e( 'Publish directly from Semrush', 'contentshake' ); ?>
                    </div>
                    <div class="cs-settings-secondary cs-settings-item-subtitle">
                        <?php _e( 'When your content is ready, select to publish it to WordPress.', 'contentshake' ); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs-settings__footer" style="margin-top: 24px;">
            <img src="<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/Security.svg'); ?>">
            <span class="cs-settings-secondary">
                <?php _e( 'Keep the token private.', 'contentshake' ); ?>
            </span>
            <a class="cs-settings__manual-link" href="https://www.semrush.com/kb/1565-how-to-use-the-semrush-connector" target="_blank">
                <u><?php _e( 'How to connect', 'contentshake' ); ?></u>&thinsp;↗
            </a>
        </div>
    </div>
    <div class="cs-settings__image-col">
        <img src="<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/banner.png?2'); ?>" srcset="<?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/banner@2x.png'); ?> 2x, <?php echo esc_attr(plugin_dir_url(__DIR__) . '/images/banner@3x.png'); ?> 3x" />
    </div>
</div>

<script>
    (function () {
        var input  = document.getElementById('<?php echo esc_js(CONTENTSHAKE_TOKEN_INPUT_ID); ?>');
        var button = document.getElementById('<?php echo esc_js(CONTENTSHAKE_COPY_BUTTON_ID); ?>');
        var label  = button.textContent;

        // On failure the token stays selected, so the user can copy it by hand.
        function flash(copied) {
            if (copied) button.classList.add('copied');
            button.textContent = copied ? button.dataset.copied : button.dataset.failed;
            setTimeout(function () {
                button.classList.remove('copied');
                button.textContent = label;
            }, 3000);
        }

        // Copies the selected token; also the fallback when the Clipboard API refuses
        // (permissions, iframe policy).
        function copySelection() {
            flash(document.execCommand('copy'));
        }

        button.addEventListener('click', function () {
            input.focus();
            input.select();

            if (navigator.clipboard) {
                navigator.clipboard.writeText(input.value).then(
                    function () { flash(true); },
                    copySelection
                );
            } else {
                copySelection();
            }
        });
    })();
</script>
