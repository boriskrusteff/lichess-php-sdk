<?php
/**
 * UserPreferences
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

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * UserPreferences Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class UserPreferences implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'UserPreferences';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'dark' => 'bool',
        'transp' => 'bool',
        'bg_img' => 'string',
        'is3d' => 'bool',
        'theme' => 'string',
        'piece_set' => 'string',
        'theme3d' => 'string',
        'piece_set3d' => 'string',
        'sound_set' => 'string',
        'blindfold' => 'int',
        'auto_queen' => 'int',
        'auto_threefold' => 'int',
        'takeback' => 'int',
        'moretime' => 'int',
        'clock_tenths' => 'int',
        'clock_bar' => 'bool',
        'clock_sound' => 'bool',
        'premove' => 'bool',
        'animation' => 'int',
        'piece_notation' => 'int',
        'captured' => 'bool',
        'follow' => 'bool',
        'highlight' => 'bool',
        'destination' => 'bool',
        'coords' => 'int',
        'replay' => 'int',
        'challenge' => 'int',
        'message' => 'int',
        'submit_move' => 'int',
        'confirm_resign' => 'int',
        'insight_share' => 'int',
        'keyboard_move' => 'int',
        'voice_move' => 'bool',
        'zen' => 'int',
        'ratings' => 'int',
        'move_event' => 'int',
        'rook_castle' => 'int',
        'flairs' => 'bool',
        'say_gg' => 'int'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'dark' => null,
        'transp' => null,
        'bg_img' => 'uri',
        'is3d' => null,
        'theme' => null,
        'piece_set' => null,
        'theme3d' => null,
        'piece_set3d' => null,
        'sound_set' => null,
        'blindfold' => null,
        'auto_queen' => null,
        'auto_threefold' => null,
        'takeback' => null,
        'moretime' => null,
        'clock_tenths' => null,
        'clock_bar' => null,
        'clock_sound' => null,
        'premove' => null,
        'animation' => null,
        'piece_notation' => null,
        'captured' => null,
        'follow' => null,
        'highlight' => null,
        'destination' => null,
        'coords' => null,
        'replay' => null,
        'challenge' => null,
        'message' => null,
        'submit_move' => null,
        'confirm_resign' => null,
        'insight_share' => null,
        'keyboard_move' => null,
        'voice_move' => null,
        'zen' => null,
        'ratings' => null,
        'move_event' => null,
        'rook_castle' => null,
        'flairs' => null,
        'say_gg' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'dark' => false,
        'transp' => false,
        'bg_img' => false,
        'is3d' => false,
        'theme' => false,
        'piece_set' => false,
        'theme3d' => false,
        'piece_set3d' => false,
        'sound_set' => false,
        'blindfold' => false,
        'auto_queen' => false,
        'auto_threefold' => false,
        'takeback' => false,
        'moretime' => false,
        'clock_tenths' => false,
        'clock_bar' => false,
        'clock_sound' => false,
        'premove' => false,
        'animation' => false,
        'piece_notation' => false,
        'captured' => false,
        'follow' => false,
        'highlight' => false,
        'destination' => false,
        'coords' => false,
        'replay' => false,
        'challenge' => false,
        'message' => false,
        'submit_move' => false,
        'confirm_resign' => false,
        'insight_share' => false,
        'keyboard_move' => false,
        'voice_move' => false,
        'zen' => false,
        'ratings' => false,
        'move_event' => false,
        'rook_castle' => false,
        'flairs' => false,
        'say_gg' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'dark' => 'dark',
        'transp' => 'transp',
        'bg_img' => 'bgImg',
        'is3d' => 'is3d',
        'theme' => 'theme',
        'piece_set' => 'pieceSet',
        'theme3d' => 'theme3d',
        'piece_set3d' => 'pieceSet3d',
        'sound_set' => 'soundSet',
        'blindfold' => 'blindfold',
        'auto_queen' => 'autoQueen',
        'auto_threefold' => 'autoThreefold',
        'takeback' => 'takeback',
        'moretime' => 'moretime',
        'clock_tenths' => 'clockTenths',
        'clock_bar' => 'clockBar',
        'clock_sound' => 'clockSound',
        'premove' => 'premove',
        'animation' => 'animation',
        'piece_notation' => 'pieceNotation',
        'captured' => 'captured',
        'follow' => 'follow',
        'highlight' => 'highlight',
        'destination' => 'destination',
        'coords' => 'coords',
        'replay' => 'replay',
        'challenge' => 'challenge',
        'message' => 'message',
        'submit_move' => 'submitMove',
        'confirm_resign' => 'confirmResign',
        'insight_share' => 'insightShare',
        'keyboard_move' => 'keyboardMove',
        'voice_move' => 'voiceMove',
        'zen' => 'zen',
        'ratings' => 'ratings',
        'move_event' => 'moveEvent',
        'rook_castle' => 'rookCastle',
        'flairs' => 'flairs',
        'say_gg' => 'sayGG'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'dark' => 'setDark',
        'transp' => 'setTransp',
        'bg_img' => 'setBgImg',
        'is3d' => 'setIs3d',
        'theme' => 'setTheme',
        'piece_set' => 'setPieceSet',
        'theme3d' => 'setTheme3d',
        'piece_set3d' => 'setPieceSet3d',
        'sound_set' => 'setSoundSet',
        'blindfold' => 'setBlindfold',
        'auto_queen' => 'setAutoQueen',
        'auto_threefold' => 'setAutoThreefold',
        'takeback' => 'setTakeback',
        'moretime' => 'setMoretime',
        'clock_tenths' => 'setClockTenths',
        'clock_bar' => 'setClockBar',
        'clock_sound' => 'setClockSound',
        'premove' => 'setPremove',
        'animation' => 'setAnimation',
        'piece_notation' => 'setPieceNotation',
        'captured' => 'setCaptured',
        'follow' => 'setFollow',
        'highlight' => 'setHighlight',
        'destination' => 'setDestination',
        'coords' => 'setCoords',
        'replay' => 'setReplay',
        'challenge' => 'setChallenge',
        'message' => 'setMessage',
        'submit_move' => 'setSubmitMove',
        'confirm_resign' => 'setConfirmResign',
        'insight_share' => 'setInsightShare',
        'keyboard_move' => 'setKeyboardMove',
        'voice_move' => 'setVoiceMove',
        'zen' => 'setZen',
        'ratings' => 'setRatings',
        'move_event' => 'setMoveEvent',
        'rook_castle' => 'setRookCastle',
        'flairs' => 'setFlairs',
        'say_gg' => 'setSayGg'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'dark' => 'getDark',
        'transp' => 'getTransp',
        'bg_img' => 'getBgImg',
        'is3d' => 'getIs3d',
        'theme' => 'getTheme',
        'piece_set' => 'getPieceSet',
        'theme3d' => 'getTheme3d',
        'piece_set3d' => 'getPieceSet3d',
        'sound_set' => 'getSoundSet',
        'blindfold' => 'getBlindfold',
        'auto_queen' => 'getAutoQueen',
        'auto_threefold' => 'getAutoThreefold',
        'takeback' => 'getTakeback',
        'moretime' => 'getMoretime',
        'clock_tenths' => 'getClockTenths',
        'clock_bar' => 'getClockBar',
        'clock_sound' => 'getClockSound',
        'premove' => 'getPremove',
        'animation' => 'getAnimation',
        'piece_notation' => 'getPieceNotation',
        'captured' => 'getCaptured',
        'follow' => 'getFollow',
        'highlight' => 'getHighlight',
        'destination' => 'getDestination',
        'coords' => 'getCoords',
        'replay' => 'getReplay',
        'challenge' => 'getChallenge',
        'message' => 'getMessage',
        'submit_move' => 'getSubmitMove',
        'confirm_resign' => 'getConfirmResign',
        'insight_share' => 'getInsightShare',
        'keyboard_move' => 'getKeyboardMove',
        'voice_move' => 'getVoiceMove',
        'zen' => 'getZen',
        'ratings' => 'getRatings',
        'move_event' => 'getMoveEvent',
        'rook_castle' => 'getRookCastle',
        'flairs' => 'getFlairs',
        'say_gg' => 'getSayGg'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }

    public const THEME_BLUE = 'blue';
    public const THEME_BLUE2 = 'blue2';
    public const THEME_BLUE3 = 'blue3';
    public const THEME_BLUE_MARBLE = 'blue-marble';
    public const THEME_CANVAS = 'canvas';
    public const THEME_WOOD = 'wood';
    public const THEME_WOOD2 = 'wood2';
    public const THEME_WOOD3 = 'wood3';
    public const THEME_WOOD4 = 'wood4';
    public const THEME_MAPLE = 'maple';
    public const THEME_MAPLE2 = 'maple2';
    public const THEME_BROWN = 'brown';
    public const THEME_LEATHER = 'leather';
    public const THEME_GREEN = 'green';
    public const THEME_MARBLE = 'marble';
    public const THEME_GREEN_PLASTIC = 'green-plastic';
    public const THEME_GREY = 'grey';
    public const THEME_METAL = 'metal';
    public const THEME_OLIVE = 'olive';
    public const THEME_NEWSPAPER = 'newspaper';
    public const THEME_PURPLE = 'purple';
    public const THEME_PURPLE_DIAG = 'purple-diag';
    public const THEME_PINK = 'pink';
    public const THEME_IC = 'ic';
    public const PIECE_SET_CBURNETT = 'cburnett';
    public const PIECE_SET_MERIDA = 'merida';
    public const PIECE_SET_ALPHA = 'alpha';
    public const PIECE_SET_PIROUETTI = 'pirouetti';
    public const PIECE_SET_CHESSNUT = 'chessnut';
    public const PIECE_SET_CHESS7 = 'chess7';
    public const PIECE_SET_REILLYCRAIG = 'reillycraig';
    public const PIECE_SET_COMPANION = 'companion';
    public const PIECE_SET_RIOHACHA = 'riohacha';
    public const PIECE_SET_KOSAL = 'kosal';
    public const PIECE_SET_LEIPZIG = 'leipzig';
    public const PIECE_SET_FANTASY = 'fantasy';
    public const PIECE_SET_SPATIAL = 'spatial';
    public const PIECE_SET_CALIFORNIA = 'california';
    public const PIECE_SET_PIXEL = 'pixel';
    public const PIECE_SET_MAESTRO = 'maestro';
    public const PIECE_SET_FRESCA = 'fresca';
    public const PIECE_SET_CARDINAL = 'cardinal';
    public const PIECE_SET_GIOCO = 'gioco';
    public const PIECE_SET_TATIANA = 'tatiana';
    public const PIECE_SET_STAUNTY = 'staunty';
    public const PIECE_SET_GOVERNOR = 'governor';
    public const PIECE_SET_DUBROVNY = 'dubrovny';
    public const PIECE_SET_ICPIECES = 'icpieces';
    public const PIECE_SET_SHAPES = 'shapes';
    public const PIECE_SET_LETTER = 'letter';
    public const THEME3D_BLACK_WHITE_ALUMINIUM = 'Black-White-Aluminium';
    public const THEME3D_BRUSHED_ALUMINIUM = 'Brushed-Aluminium';
    public const THEME3D_CHINA_BLUE = 'China-Blue';
    public const THEME3D_CHINA_GREEN = 'China-Green';
    public const THEME3D_CHINA_GREY = 'China-Grey';
    public const THEME3D_CHINA_SCARLET = 'China-Scarlet';
    public const THEME3D_CLASSIC_BLUE = 'Classic-Blue';
    public const THEME3D_GOLD_SILVER = 'Gold-Silver';
    public const THEME3D_LIGHT_WOOD = 'Light-Wood';
    public const THEME3D_POWER_COATED = 'Power-Coated';
    public const THEME3D_ROSEWOOD = 'Rosewood';
    public const THEME3D_MARBLE = 'Marble';
    public const THEME3D_WAX = 'Wax';
    public const THEME3D_JADE = 'Jade';
    public const THEME3D_WOODI = 'Woodi';
    public const PIECE_SET3D_BASIC = 'Basic';
    public const PIECE_SET3D_WOOD = 'Wood';
    public const PIECE_SET3D_METAL = 'Metal';
    public const PIECE_SET3D_RED_V_BLUE = 'RedVBlue';
    public const PIECE_SET3D_MODERN_JADE = 'ModernJade';
    public const PIECE_SET3D_MODERN_WOOD = 'ModernWood';
    public const PIECE_SET3D_GLASS = 'Glass';
    public const PIECE_SET3D_TRIMMED = 'Trimmed';
    public const PIECE_SET3D_EXPERIMENTAL = 'Experimental';
    public const PIECE_SET3D_STAUNTON = 'Staunton';
    public const PIECE_SET3D_CUBES_AND_PI = 'CubesAndPi';
    public const SOUND_SET_SILENT = 'silent';
    public const SOUND_SET_STANDARD = 'standard';
    public const SOUND_SET_PIANO = 'piano';
    public const SOUND_SET_NES = 'nes';
    public const SOUND_SET_SFX = 'sfx';
    public const SOUND_SET_FUTURISTIC = 'futuristic';
    public const SOUND_SET_ROBOT = 'robot';
    public const SOUND_SET_MUSIC = 'music';
    public const SOUND_SET_SPEECH = 'speech';
    public const SAY_GG_NUMBER_0 = 0;
    public const SAY_GG_NUMBER_1 = 1;
    public const SAY_GG_NUMBER_2 = 2;

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getThemeAllowableValues()
    {
        return [
            self::THEME_BLUE,
            self::THEME_BLUE2,
            self::THEME_BLUE3,
            self::THEME_BLUE_MARBLE,
            self::THEME_CANVAS,
            self::THEME_WOOD,
            self::THEME_WOOD2,
            self::THEME_WOOD3,
            self::THEME_WOOD4,
            self::THEME_MAPLE,
            self::THEME_MAPLE2,
            self::THEME_BROWN,
            self::THEME_LEATHER,
            self::THEME_GREEN,
            self::THEME_MARBLE,
            self::THEME_GREEN_PLASTIC,
            self::THEME_GREY,
            self::THEME_METAL,
            self::THEME_OLIVE,
            self::THEME_NEWSPAPER,
            self::THEME_PURPLE,
            self::THEME_PURPLE_DIAG,
            self::THEME_PINK,
            self::THEME_IC,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPieceSetAllowableValues()
    {
        return [
            self::PIECE_SET_CBURNETT,
            self::PIECE_SET_MERIDA,
            self::PIECE_SET_ALPHA,
            self::PIECE_SET_PIROUETTI,
            self::PIECE_SET_CHESSNUT,
            self::PIECE_SET_CHESS7,
            self::PIECE_SET_REILLYCRAIG,
            self::PIECE_SET_COMPANION,
            self::PIECE_SET_RIOHACHA,
            self::PIECE_SET_KOSAL,
            self::PIECE_SET_LEIPZIG,
            self::PIECE_SET_FANTASY,
            self::PIECE_SET_SPATIAL,
            self::PIECE_SET_CALIFORNIA,
            self::PIECE_SET_PIXEL,
            self::PIECE_SET_MAESTRO,
            self::PIECE_SET_FRESCA,
            self::PIECE_SET_CARDINAL,
            self::PIECE_SET_GIOCO,
            self::PIECE_SET_TATIANA,
            self::PIECE_SET_STAUNTY,
            self::PIECE_SET_GOVERNOR,
            self::PIECE_SET_DUBROVNY,
            self::PIECE_SET_ICPIECES,
            self::PIECE_SET_SHAPES,
            self::PIECE_SET_LETTER,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getTheme3dAllowableValues()
    {
        return [
            self::THEME3D_BLACK_WHITE_ALUMINIUM,
            self::THEME3D_BRUSHED_ALUMINIUM,
            self::THEME3D_CHINA_BLUE,
            self::THEME3D_CHINA_GREEN,
            self::THEME3D_CHINA_GREY,
            self::THEME3D_CHINA_SCARLET,
            self::THEME3D_CLASSIC_BLUE,
            self::THEME3D_GOLD_SILVER,
            self::THEME3D_LIGHT_WOOD,
            self::THEME3D_POWER_COATED,
            self::THEME3D_ROSEWOOD,
            self::THEME3D_MARBLE,
            self::THEME3D_WAX,
            self::THEME3D_JADE,
            self::THEME3D_WOODI,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPieceSet3dAllowableValues()
    {
        return [
            self::PIECE_SET3D_BASIC,
            self::PIECE_SET3D_WOOD,
            self::PIECE_SET3D_METAL,
            self::PIECE_SET3D_RED_V_BLUE,
            self::PIECE_SET3D_MODERN_JADE,
            self::PIECE_SET3D_MODERN_WOOD,
            self::PIECE_SET3D_GLASS,
            self::PIECE_SET3D_TRIMMED,
            self::PIECE_SET3D_EXPERIMENTAL,
            self::PIECE_SET3D_STAUNTON,
            self::PIECE_SET3D_CUBES_AND_PI,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getSoundSetAllowableValues()
    {
        return [
            self::SOUND_SET_SILENT,
            self::SOUND_SET_STANDARD,
            self::SOUND_SET_PIANO,
            self::SOUND_SET_NES,
            self::SOUND_SET_SFX,
            self::SOUND_SET_FUTURISTIC,
            self::SOUND_SET_ROBOT,
            self::SOUND_SET_MUSIC,
            self::SOUND_SET_SPEECH,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getSayGgAllowableValues()
    {
        return [
            self::SAY_GG_NUMBER_0,
            self::SAY_GG_NUMBER_1,
            self::SAY_GG_NUMBER_2,
        ];
    }

    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('dark', $data ?? [], null);
        $this->setIfExists('transp', $data ?? [], null);
        $this->setIfExists('bg_img', $data ?? [], null);
        $this->setIfExists('is3d', $data ?? [], null);
        $this->setIfExists('theme', $data ?? [], null);
        $this->setIfExists('piece_set', $data ?? [], null);
        $this->setIfExists('theme3d', $data ?? [], null);
        $this->setIfExists('piece_set3d', $data ?? [], null);
        $this->setIfExists('sound_set', $data ?? [], null);
        $this->setIfExists('blindfold', $data ?? [], null);
        $this->setIfExists('auto_queen', $data ?? [], null);
        $this->setIfExists('auto_threefold', $data ?? [], null);
        $this->setIfExists('takeback', $data ?? [], null);
        $this->setIfExists('moretime', $data ?? [], null);
        $this->setIfExists('clock_tenths', $data ?? [], null);
        $this->setIfExists('clock_bar', $data ?? [], null);
        $this->setIfExists('clock_sound', $data ?? [], null);
        $this->setIfExists('premove', $data ?? [], null);
        $this->setIfExists('animation', $data ?? [], null);
        $this->setIfExists('piece_notation', $data ?? [], null);
        $this->setIfExists('captured', $data ?? [], null);
        $this->setIfExists('follow', $data ?? [], null);
        $this->setIfExists('highlight', $data ?? [], null);
        $this->setIfExists('destination', $data ?? [], null);
        $this->setIfExists('coords', $data ?? [], null);
        $this->setIfExists('replay', $data ?? [], null);
        $this->setIfExists('challenge', $data ?? [], null);
        $this->setIfExists('message', $data ?? [], null);
        $this->setIfExists('submit_move', $data ?? [], null);
        $this->setIfExists('confirm_resign', $data ?? [], null);
        $this->setIfExists('insight_share', $data ?? [], null);
        $this->setIfExists('keyboard_move', $data ?? [], null);
        $this->setIfExists('voice_move', $data ?? [], null);
        $this->setIfExists('zen', $data ?? [], null);
        $this->setIfExists('ratings', $data ?? [], null);
        $this->setIfExists('move_event', $data ?? [], null);
        $this->setIfExists('rook_castle', $data ?? [], null);
        $this->setIfExists('flairs', $data ?? [], null);
        $this->setIfExists('say_gg', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        $allowedValues = $this->getThemeAllowableValues();
        if (!is_null($this->container['theme']) && !in_array($this->container['theme'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'theme', must be one of '%s'",
                $this->container['theme'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getPieceSetAllowableValues();
        if (!is_null($this->container['piece_set']) && !in_array($this->container['piece_set'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'piece_set', must be one of '%s'",
                $this->container['piece_set'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getTheme3dAllowableValues();
        if (!is_null($this->container['theme3d']) && !in_array($this->container['theme3d'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'theme3d', must be one of '%s'",
                $this->container['theme3d'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getPieceSet3dAllowableValues();
        if (!is_null($this->container['piece_set3d']) && !in_array($this->container['piece_set3d'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'piece_set3d', must be one of '%s'",
                $this->container['piece_set3d'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getSoundSetAllowableValues();
        if (!is_null($this->container['sound_set']) && !in_array($this->container['sound_set'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'sound_set', must be one of '%s'",
                $this->container['sound_set'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getSayGgAllowableValues();
        if (!is_null($this->container['say_gg']) && !in_array($this->container['say_gg'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'say_gg', must be one of '%s'",
                $this->container['say_gg'],
                implode("', '", $allowedValues)
            );
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets dark
     *
     * @return bool|null
     */
    public function getDark()
    {
        return $this->container['dark'];
    }

    /**
     * Sets dark
     *
     * @param bool|null $dark dark
     *
     * @return self
     */
    public function setDark($dark)
    {
        if (is_null($dark)) {
            throw new \InvalidArgumentException('non-nullable dark cannot be null');
        }
        $this->container['dark'] = $dark;

        return $this;
    }

    /**
     * Gets transp
     *
     * @return bool|null
     */
    public function getTransp()
    {
        return $this->container['transp'];
    }

    /**
     * Sets transp
     *
     * @param bool|null $transp transp
     *
     * @return self
     */
    public function setTransp($transp)
    {
        if (is_null($transp)) {
            throw new \InvalidArgumentException('non-nullable transp cannot be null');
        }
        $this->container['transp'] = $transp;

        return $this;
    }

    /**
     * Gets bg_img
     *
     * @return string|null
     */
    public function getBgImg()
    {
        return $this->container['bg_img'];
    }

    /**
     * Sets bg_img
     *
     * @param string|null $bg_img bg_img
     *
     * @return self
     */
    public function setBgImg($bg_img)
    {
        if (is_null($bg_img)) {
            throw new \InvalidArgumentException('non-nullable bg_img cannot be null');
        }
        $this->container['bg_img'] = $bg_img;

        return $this;
    }

    /**
     * Gets is3d
     *
     * @return bool|null
     */
    public function getIs3d()
    {
        return $this->container['is3d'];
    }

    /**
     * Sets is3d
     *
     * @param bool|null $is3d is3d
     *
     * @return self
     */
    public function setIs3d($is3d)
    {
        if (is_null($is3d)) {
            throw new \InvalidArgumentException('non-nullable is3d cannot be null');
        }
        $this->container['is3d'] = $is3d;

        return $this;
    }

    /**
     * Gets theme
     *
     * @return string|null
     */
    public function getTheme()
    {
        return $this->container['theme'];
    }

    /**
     * Sets theme
     *
     * @param string|null $theme theme
     *
     * @return self
     */
    public function setTheme($theme)
    {
        if (is_null($theme)) {
            throw new \InvalidArgumentException('non-nullable theme cannot be null');
        }
        $allowedValues = $this->getThemeAllowableValues();
        if (!in_array($theme, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'theme', must be one of '%s'",
                    $theme,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['theme'] = $theme;

        return $this;
    }

    /**
     * Gets piece_set
     *
     * @return string|null
     */
    public function getPieceSet()
    {
        return $this->container['piece_set'];
    }

    /**
     * Sets piece_set
     *
     * @param string|null $piece_set piece_set
     *
     * @return self
     */
    public function setPieceSet($piece_set)
    {
        if (is_null($piece_set)) {
            throw new \InvalidArgumentException('non-nullable piece_set cannot be null');
        }
        $allowedValues = $this->getPieceSetAllowableValues();
        if (!in_array($piece_set, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'piece_set', must be one of '%s'",
                    $piece_set,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['piece_set'] = $piece_set;

        return $this;
    }

    /**
     * Gets theme3d
     *
     * @return string|null
     */
    public function getTheme3d()
    {
        return $this->container['theme3d'];
    }

    /**
     * Sets theme3d
     *
     * @param string|null $theme3d theme3d
     *
     * @return self
     */
    public function setTheme3d($theme3d)
    {
        if (is_null($theme3d)) {
            throw new \InvalidArgumentException('non-nullable theme3d cannot be null');
        }
        $allowedValues = $this->getTheme3dAllowableValues();
        if (!in_array($theme3d, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'theme3d', must be one of '%s'",
                    $theme3d,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['theme3d'] = $theme3d;

        return $this;
    }

    /**
     * Gets piece_set3d
     *
     * @return string|null
     */
    public function getPieceSet3d()
    {
        return $this->container['piece_set3d'];
    }

    /**
     * Sets piece_set3d
     *
     * @param string|null $piece_set3d piece_set3d
     *
     * @return self
     */
    public function setPieceSet3d($piece_set3d)
    {
        if (is_null($piece_set3d)) {
            throw new \InvalidArgumentException('non-nullable piece_set3d cannot be null');
        }
        $allowedValues = $this->getPieceSet3dAllowableValues();
        if (!in_array($piece_set3d, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'piece_set3d', must be one of '%s'",
                    $piece_set3d,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['piece_set3d'] = $piece_set3d;

        return $this;
    }

    /**
     * Gets sound_set
     *
     * @return string|null
     */
    public function getSoundSet()
    {
        return $this->container['sound_set'];
    }

    /**
     * Sets sound_set
     *
     * @param string|null $sound_set sound_set
     *
     * @return self
     */
    public function setSoundSet($sound_set)
    {
        if (is_null($sound_set)) {
            throw new \InvalidArgumentException('non-nullable sound_set cannot be null');
        }
        $allowedValues = $this->getSoundSetAllowableValues();
        if (!in_array($sound_set, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'sound_set', must be one of '%s'",
                    $sound_set,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['sound_set'] = $sound_set;

        return $this;
    }

    /**
     * Gets blindfold
     *
     * @return int|null
     */
    public function getBlindfold()
    {
        return $this->container['blindfold'];
    }

    /**
     * Sets blindfold
     *
     * @param int|null $blindfold blindfold
     *
     * @return self
     */
    public function setBlindfold($blindfold)
    {
        if (is_null($blindfold)) {
            throw new \InvalidArgumentException('non-nullable blindfold cannot be null');
        }
        $this->container['blindfold'] = $blindfold;

        return $this;
    }

    /**
     * Gets auto_queen
     *
     * @return int|null
     */
    public function getAutoQueen()
    {
        return $this->container['auto_queen'];
    }

    /**
     * Sets auto_queen
     *
     * @param int|null $auto_queen auto_queen
     *
     * @return self
     */
    public function setAutoQueen($auto_queen)
    {
        if (is_null($auto_queen)) {
            throw new \InvalidArgumentException('non-nullable auto_queen cannot be null');
        }
        $this->container['auto_queen'] = $auto_queen;

        return $this;
    }

    /**
     * Gets auto_threefold
     *
     * @return int|null
     */
    public function getAutoThreefold()
    {
        return $this->container['auto_threefold'];
    }

    /**
     * Sets auto_threefold
     *
     * @param int|null $auto_threefold auto_threefold
     *
     * @return self
     */
    public function setAutoThreefold($auto_threefold)
    {
        if (is_null($auto_threefold)) {
            throw new \InvalidArgumentException('non-nullable auto_threefold cannot be null');
        }
        $this->container['auto_threefold'] = $auto_threefold;

        return $this;
    }

    /**
     * Gets takeback
     *
     * @return int|null
     */
    public function getTakeback()
    {
        return $this->container['takeback'];
    }

    /**
     * Sets takeback
     *
     * @param int|null $takeback takeback
     *
     * @return self
     */
    public function setTakeback($takeback)
    {
        if (is_null($takeback)) {
            throw new \InvalidArgumentException('non-nullable takeback cannot be null');
        }
        $this->container['takeback'] = $takeback;

        return $this;
    }

    /**
     * Gets moretime
     *
     * @return int|null
     */
    public function getMoretime()
    {
        return $this->container['moretime'];
    }

    /**
     * Sets moretime
     *
     * @param int|null $moretime moretime
     *
     * @return self
     */
    public function setMoretime($moretime)
    {
        if (is_null($moretime)) {
            throw new \InvalidArgumentException('non-nullable moretime cannot be null');
        }
        $this->container['moretime'] = $moretime;

        return $this;
    }

    /**
     * Gets clock_tenths
     *
     * @return int|null
     */
    public function getClockTenths()
    {
        return $this->container['clock_tenths'];
    }

    /**
     * Sets clock_tenths
     *
     * @param int|null $clock_tenths clock_tenths
     *
     * @return self
     */
    public function setClockTenths($clock_tenths)
    {
        if (is_null($clock_tenths)) {
            throw new \InvalidArgumentException('non-nullable clock_tenths cannot be null');
        }
        $this->container['clock_tenths'] = $clock_tenths;

        return $this;
    }

    /**
     * Gets clock_bar
     *
     * @return bool|null
     */
    public function getClockBar()
    {
        return $this->container['clock_bar'];
    }

    /**
     * Sets clock_bar
     *
     * @param bool|null $clock_bar clock_bar
     *
     * @return self
     */
    public function setClockBar($clock_bar)
    {
        if (is_null($clock_bar)) {
            throw new \InvalidArgumentException('non-nullable clock_bar cannot be null');
        }
        $this->container['clock_bar'] = $clock_bar;

        return $this;
    }

    /**
     * Gets clock_sound
     *
     * @return bool|null
     */
    public function getClockSound()
    {
        return $this->container['clock_sound'];
    }

    /**
     * Sets clock_sound
     *
     * @param bool|null $clock_sound clock_sound
     *
     * @return self
     */
    public function setClockSound($clock_sound)
    {
        if (is_null($clock_sound)) {
            throw new \InvalidArgumentException('non-nullable clock_sound cannot be null');
        }
        $this->container['clock_sound'] = $clock_sound;

        return $this;
    }

    /**
     * Gets premove
     *
     * @return bool|null
     */
    public function getPremove()
    {
        return $this->container['premove'];
    }

    /**
     * Sets premove
     *
     * @param bool|null $premove premove
     *
     * @return self
     */
    public function setPremove($premove)
    {
        if (is_null($premove)) {
            throw new \InvalidArgumentException('non-nullable premove cannot be null');
        }
        $this->container['premove'] = $premove;

        return $this;
    }

    /**
     * Gets animation
     *
     * @return int|null
     */
    public function getAnimation()
    {
        return $this->container['animation'];
    }

    /**
     * Sets animation
     *
     * @param int|null $animation animation
     *
     * @return self
     */
    public function setAnimation($animation)
    {
        if (is_null($animation)) {
            throw new \InvalidArgumentException('non-nullable animation cannot be null');
        }
        $this->container['animation'] = $animation;

        return $this;
    }

    /**
     * Gets piece_notation
     *
     * @return int|null
     */
    public function getPieceNotation()
    {
        return $this->container['piece_notation'];
    }

    /**
     * Sets piece_notation
     *
     * @param int|null $piece_notation piece_notation
     *
     * @return self
     */
    public function setPieceNotation($piece_notation)
    {
        if (is_null($piece_notation)) {
            throw new \InvalidArgumentException('non-nullable piece_notation cannot be null');
        }
        $this->container['piece_notation'] = $piece_notation;

        return $this;
    }

    /**
     * Gets captured
     *
     * @return bool|null
     */
    public function getCaptured()
    {
        return $this->container['captured'];
    }

    /**
     * Sets captured
     *
     * @param bool|null $captured captured
     *
     * @return self
     */
    public function setCaptured($captured)
    {
        if (is_null($captured)) {
            throw new \InvalidArgumentException('non-nullable captured cannot be null');
        }
        $this->container['captured'] = $captured;

        return $this;
    }

    /**
     * Gets follow
     *
     * @return bool|null
     */
    public function getFollow()
    {
        return $this->container['follow'];
    }

    /**
     * Sets follow
     *
     * @param bool|null $follow follow
     *
     * @return self
     */
    public function setFollow($follow)
    {
        if (is_null($follow)) {
            throw new \InvalidArgumentException('non-nullable follow cannot be null');
        }
        $this->container['follow'] = $follow;

        return $this;
    }

    /**
     * Gets highlight
     *
     * @return bool|null
     */
    public function getHighlight()
    {
        return $this->container['highlight'];
    }

    /**
     * Sets highlight
     *
     * @param bool|null $highlight highlight
     *
     * @return self
     */
    public function setHighlight($highlight)
    {
        if (is_null($highlight)) {
            throw new \InvalidArgumentException('non-nullable highlight cannot be null');
        }
        $this->container['highlight'] = $highlight;

        return $this;
    }

    /**
     * Gets destination
     *
     * @return bool|null
     */
    public function getDestination()
    {
        return $this->container['destination'];
    }

    /**
     * Sets destination
     *
     * @param bool|null $destination destination
     *
     * @return self
     */
    public function setDestination($destination)
    {
        if (is_null($destination)) {
            throw new \InvalidArgumentException('non-nullable destination cannot be null');
        }
        $this->container['destination'] = $destination;

        return $this;
    }

    /**
     * Gets coords
     *
     * @return int|null
     */
    public function getCoords()
    {
        return $this->container['coords'];
    }

    /**
     * Sets coords
     *
     * @param int|null $coords coords
     *
     * @return self
     */
    public function setCoords($coords)
    {
        if (is_null($coords)) {
            throw new \InvalidArgumentException('non-nullable coords cannot be null');
        }
        $this->container['coords'] = $coords;

        return $this;
    }

    /**
     * Gets replay
     *
     * @return int|null
     */
    public function getReplay()
    {
        return $this->container['replay'];
    }

    /**
     * Sets replay
     *
     * @param int|null $replay replay
     *
     * @return self
     */
    public function setReplay($replay)
    {
        if (is_null($replay)) {
            throw new \InvalidArgumentException('non-nullable replay cannot be null');
        }
        $this->container['replay'] = $replay;

        return $this;
    }

    /**
     * Gets challenge
     *
     * @return int|null
     */
    public function getChallenge()
    {
        return $this->container['challenge'];
    }

    /**
     * Sets challenge
     *
     * @param int|null $challenge challenge
     *
     * @return self
     */
    public function setChallenge($challenge)
    {
        if (is_null($challenge)) {
            throw new \InvalidArgumentException('non-nullable challenge cannot be null');
        }
        $this->container['challenge'] = $challenge;

        return $this;
    }

    /**
     * Gets message
     *
     * @return int|null
     */
    public function getMessage()
    {
        return $this->container['message'];
    }

    /**
     * Sets message
     *
     * @param int|null $message message
     *
     * @return self
     */
    public function setMessage($message)
    {
        if (is_null($message)) {
            throw new \InvalidArgumentException('non-nullable message cannot be null');
        }
        $this->container['message'] = $message;

        return $this;
    }

    /**
     * Gets submit_move
     *
     * @return int|null
     */
    public function getSubmitMove()
    {
        return $this->container['submit_move'];
    }

    /**
     * Sets submit_move
     *
     * @param int|null $submit_move submit_move
     *
     * @return self
     */
    public function setSubmitMove($submit_move)
    {
        if (is_null($submit_move)) {
            throw new \InvalidArgumentException('non-nullable submit_move cannot be null');
        }
        $this->container['submit_move'] = $submit_move;

        return $this;
    }

    /**
     * Gets confirm_resign
     *
     * @return int|null
     */
    public function getConfirmResign()
    {
        return $this->container['confirm_resign'];
    }

    /**
     * Sets confirm_resign
     *
     * @param int|null $confirm_resign confirm_resign
     *
     * @return self
     */
    public function setConfirmResign($confirm_resign)
    {
        if (is_null($confirm_resign)) {
            throw new \InvalidArgumentException('non-nullable confirm_resign cannot be null');
        }
        $this->container['confirm_resign'] = $confirm_resign;

        return $this;
    }

    /**
     * Gets insight_share
     *
     * @return int|null
     */
    public function getInsightShare()
    {
        return $this->container['insight_share'];
    }

    /**
     * Sets insight_share
     *
     * @param int|null $insight_share insight_share
     *
     * @return self
     */
    public function setInsightShare($insight_share)
    {
        if (is_null($insight_share)) {
            throw new \InvalidArgumentException('non-nullable insight_share cannot be null');
        }
        $this->container['insight_share'] = $insight_share;

        return $this;
    }

    /**
     * Gets keyboard_move
     *
     * @return int|null
     */
    public function getKeyboardMove()
    {
        return $this->container['keyboard_move'];
    }

    /**
     * Sets keyboard_move
     *
     * @param int|null $keyboard_move keyboard_move
     *
     * @return self
     */
    public function setKeyboardMove($keyboard_move)
    {
        if (is_null($keyboard_move)) {
            throw new \InvalidArgumentException('non-nullable keyboard_move cannot be null');
        }
        $this->container['keyboard_move'] = $keyboard_move;

        return $this;
    }

    /**
     * Gets voice_move
     *
     * @return bool|null
     */
    public function getVoiceMove()
    {
        return $this->container['voice_move'];
    }

    /**
     * Sets voice_move
     *
     * @param bool|null $voice_move voice_move
     *
     * @return self
     */
    public function setVoiceMove($voice_move)
    {
        if (is_null($voice_move)) {
            throw new \InvalidArgumentException('non-nullable voice_move cannot be null');
        }
        $this->container['voice_move'] = $voice_move;

        return $this;
    }

    /**
     * Gets zen
     *
     * @return int|null
     */
    public function getZen()
    {
        return $this->container['zen'];
    }

    /**
     * Sets zen
     *
     * @param int|null $zen zen
     *
     * @return self
     */
    public function setZen($zen)
    {
        if (is_null($zen)) {
            throw new \InvalidArgumentException('non-nullable zen cannot be null');
        }
        $this->container['zen'] = $zen;

        return $this;
    }

    /**
     * Gets ratings
     *
     * @return int|null
     */
    public function getRatings()
    {
        return $this->container['ratings'];
    }

    /**
     * Sets ratings
     *
     * @param int|null $ratings ratings
     *
     * @return self
     */
    public function setRatings($ratings)
    {
        if (is_null($ratings)) {
            throw new \InvalidArgumentException('non-nullable ratings cannot be null');
        }
        $this->container['ratings'] = $ratings;

        return $this;
    }

    /**
     * Gets move_event
     *
     * @return int|null
     */
    public function getMoveEvent()
    {
        return $this->container['move_event'];
    }

    /**
     * Sets move_event
     *
     * @param int|null $move_event move_event
     *
     * @return self
     */
    public function setMoveEvent($move_event)
    {
        if (is_null($move_event)) {
            throw new \InvalidArgumentException('non-nullable move_event cannot be null');
        }
        $this->container['move_event'] = $move_event;

        return $this;
    }

    /**
     * Gets rook_castle
     *
     * @return int|null
     */
    public function getRookCastle()
    {
        return $this->container['rook_castle'];
    }

    /**
     * Sets rook_castle
     *
     * @param int|null $rook_castle rook_castle
     *
     * @return self
     */
    public function setRookCastle($rook_castle)
    {
        if (is_null($rook_castle)) {
            throw new \InvalidArgumentException('non-nullable rook_castle cannot be null');
        }
        $this->container['rook_castle'] = $rook_castle;

        return $this;
    }

    /**
     * Gets flairs
     *
     * @return bool|null
     */
    public function getFlairs()
    {
        return $this->container['flairs'];
    }

    /**
     * Sets flairs
     *
     * @param bool|null $flairs flairs
     *
     * @return self
     */
    public function setFlairs($flairs)
    {
        if (is_null($flairs)) {
            throw new \InvalidArgumentException('non-nullable flairs cannot be null');
        }
        $this->container['flairs'] = $flairs;

        return $this;
    }

    /**
     * Gets say_gg
     *
     * @return int|null
     */
    public function getSayGg()
    {
        return $this->container['say_gg'];
    }

    /**
     * Sets say_gg
     *
     * @param int|null $say_gg 0 = No, 1 = When losing, 2 = When losing or drawing
     *
     * @return self
     */
    public function setSayGg($say_gg)
    {
        if (is_null($say_gg)) {
            throw new \InvalidArgumentException('non-nullable say_gg cannot be null');
        }
        $allowedValues = $this->getSayGgAllowableValues();
        if (!in_array($say_gg, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'say_gg', must be one of '%s'",
                    $say_gg,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['say_gg'] = $say_gg;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


