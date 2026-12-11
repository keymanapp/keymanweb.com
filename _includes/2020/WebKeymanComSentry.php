<?php
  declare(strict_types=1);

  namespace Keyman\Site\com\keyman\web;

  require_once(__DIR__ . '/../../_common/KeymanSentry.php');
  require_once(__DIR__ . '/../../_common/KeymanHosts.php');
  require_once(__DIR__ . '/../../_common/SiteEnvironment.php');

  use Keyman\Site\Common\KeymanSentry;
  use Keyman\Site\Common\KeymanHosts;
  use Keyman\Site\Common\SiteEnvironment;

  class WebKeymanComSentry {
    static function init() {
      if(!empty(SiteEnvironment::$SENTRY_DSN_KEYMANWEB_COM)) {
        KeymanSentry::Init(SiteEnvironment::$SENTRY_DSN_KEYMANWEB_COM);
      }
    }
    static function GetBrowserHTML($kmwbuild) {
      $tier = KeymanHosts::Instance()->TierName();
      return KeymanSentry::GetBrowserHTML(SiteEnvironment::$SENTRY_DSN_KEYMANWEB_COM, $tier == 'stable' ? $kmwbuild : "$kmwbuild-$tier");
    }
  }