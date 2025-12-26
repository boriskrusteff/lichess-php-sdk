<?php
/**
 * BroadcastTiebreakExtendedCode
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Model;
use \Lichess\ObjectSerializer;

/**
 * BroadcastTiebreakExtendedCode Class Doc Comment
 *
 * @category Class
 * @description Extended tiebreak code
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class BroadcastTiebreakExtendedCode
{
    /**
     * Possible values of this enum
     */
    public const AOB = 'AOB';

    public const APPO = 'APPO';

    public const APRO = 'APRO';

    public const ARO = 'ARO';

    public const ARO_C1 = 'ARO-C1';

    public const ARO_C2 = 'ARO-C2';

    public const ARO_M1 = 'ARO-M1';

    public const ARO_M2 = 'ARO-M2';

    public const BH = 'BH';

    public const BH_C1 = 'BH-C1';

    public const BH_C2 = 'BH-C2';

    public const BH_M1 = 'BH-M1';

    public const BH_M2 = 'BH-M2';

    public const BPG = 'BPG';

    public const BWG = 'BWG';

    public const DE = 'DE';

    public const FB = 'FB';

    public const FB_C1 = 'FB-C1';

    public const FB_C2 = 'FB-C2';

    public const FB_M1 = 'FB-M1';

    public const FB_M2 = 'FB-M2';

    public const KS = 'KS';

    public const PS = 'PS';

    public const PS_C1 = 'PS-C1';

    public const PS_C2 = 'PS-C2';

    public const PS_M1 = 'PS-M1';

    public const PS_M2 = 'PS-M2';

    public const PTP = 'PTP';

    public const SB = 'SB';

    public const SB_C1 = 'SB-C1';

    public const SB_C2 = 'SB-C2';

    public const SB_M1 = 'SB-M1';

    public const SB_M2 = 'SB-M2';

    public const TPR = 'TPR';

    public const WON = 'WON';

    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::AOB,
            self::APPO,
            self::APRO,
            self::ARO,
            self::ARO_C1,
            self::ARO_C2,
            self::ARO_M1,
            self::ARO_M2,
            self::BH,
            self::BH_C1,
            self::BH_C2,
            self::BH_M1,
            self::BH_M2,
            self::BPG,
            self::BWG,
            self::DE,
            self::FB,
            self::FB_C1,
            self::FB_C2,
            self::FB_M1,
            self::FB_M2,
            self::KS,
            self::PS,
            self::PS_C1,
            self::PS_C2,
            self::PS_M1,
            self::PS_M2,
            self::PTP,
            self::SB,
            self::SB_C1,
            self::SB_C2,
            self::SB_M1,
            self::SB_M2,
            self::TPR,
            self::WON
        ];
    }
}


