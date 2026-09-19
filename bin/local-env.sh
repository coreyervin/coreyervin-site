#!/usr/bin/env bash
# Sourceable environment for driving the Local by Flywheel site from this repo.
#   source bin/local-env.sh
#
# Local site "coreyervin" (Local 10.1.2+7004), site id YT8iV88fW.
# Values mirror the .envrc Local generates at $LOCAL_SITE/app/.envrc.

LOCAL_SUPPORT="$HOME/Library/Application Support/Local"
export LOCAL_SITE_ID="YT8iV88fW"
export LOCAL_SITE="$HOME/Local Sites/coreyervin"
export WP_ROOT="$LOCAL_SITE/app/public"
export SITE_URL="http://coreyervin.local"

export MYSQL_HOME="$LOCAL_SUPPORT/run/$LOCAL_SITE_ID/conf/mysql"
export PHPRC="$LOCAL_SUPPORT/run/$LOCAL_SITE_ID/conf/php"
export WP_CLI_CONFIG_PATH="/Applications/Local.app/Contents/Resources/extraResources/bin/wp-cli/config.yaml"
export WP_CLI_DISABLE_AUTO_CHECK_UPDATE=1

export PATH="$LOCAL_SUPPORT/lightning-services/mysql-8.4.0+2/bin/darwin-arm64/bin:$PATH"
export PATH="$LOCAL_SUPPORT/lightning-services/php-8.2.29+0/bin/darwin-arm64/bin:$PATH"
export PATH="/Applications/Local.app/Contents/Resources/extraResources/bin/wp-cli/posix:$PATH"
