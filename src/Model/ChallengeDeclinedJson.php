<?php
/**
 * ChallengeDeclinedJson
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
 * ChallengeDeclinedJson Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class ChallengeDeclinedJson implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'ChallengeDeclinedJson';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'id' => 'string',
        'url' => 'string',
        'status' => '\Lichess\Model\ChallengeStatus',
        'challenger' => '\Lichess\Model\ChallengeUser',
        'dest_user' => '\Lichess\Model\ChallengeUser',
        'variant' => '\Lichess\Model\Variant',
        'rated' => 'bool',
        'speed' => '\Lichess\Model\Speed',
        'time_control' => '\Lichess\Model\TimeControl',
        'color' => '\Lichess\Model\ChallengeColor',
        'final_color' => '\Lichess\Model\GameColor',
        'perf' => '\Lichess\Model\ChallengeJsonPerf',
        'direction' => 'string',
        'initial_fen' => 'string',
        'rematch_of' => 'string',
        'decline_reason' => 'string',
        'decline_reason_key' => 'string'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'id' => null,
        'url' => 'uri',
        'status' => null,
        'challenger' => null,
        'dest_user' => null,
        'variant' => null,
        'rated' => null,
        'speed' => null,
        'time_control' => null,
        'color' => null,
        'final_color' => null,
        'perf' => null,
        'direction' => null,
        'initial_fen' => null,
        'rematch_of' => null,
        'decline_reason' => null,
        'decline_reason_key' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'id' => false,
        'url' => false,
        'status' => false,
        'challenger' => false,
        'dest_user' => false,
        'variant' => false,
        'rated' => false,
        'speed' => false,
        'time_control' => false,
        'color' => false,
        'final_color' => false,
        'perf' => false,
        'direction' => false,
        'initial_fen' => false,
        'rematch_of' => false,
        'decline_reason' => false,
        'decline_reason_key' => false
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
        'id' => 'id',
        'url' => 'url',
        'status' => 'status',
        'challenger' => 'challenger',
        'dest_user' => 'destUser',
        'variant' => 'variant',
        'rated' => 'rated',
        'speed' => 'speed',
        'time_control' => 'timeControl',
        'color' => 'color',
        'final_color' => 'finalColor',
        'perf' => 'perf',
        'direction' => 'direction',
        'initial_fen' => 'initialFen',
        'rematch_of' => 'rematchOf',
        'decline_reason' => 'declineReason',
        'decline_reason_key' => 'declineReasonKey'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'id' => 'setId',
        'url' => 'setUrl',
        'status' => 'setStatus',
        'challenger' => 'setChallenger',
        'dest_user' => 'setDestUser',
        'variant' => 'setVariant',
        'rated' => 'setRated',
        'speed' => 'setSpeed',
        'time_control' => 'setTimeControl',
        'color' => 'setColor',
        'final_color' => 'setFinalColor',
        'perf' => 'setPerf',
        'direction' => 'setDirection',
        'initial_fen' => 'setInitialFen',
        'rematch_of' => 'setRematchOf',
        'decline_reason' => 'setDeclineReason',
        'decline_reason_key' => 'setDeclineReasonKey'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'id' => 'getId',
        'url' => 'getUrl',
        'status' => 'getStatus',
        'challenger' => 'getChallenger',
        'dest_user' => 'getDestUser',
        'variant' => 'getVariant',
        'rated' => 'getRated',
        'speed' => 'getSpeed',
        'time_control' => 'getTimeControl',
        'color' => 'getColor',
        'final_color' => 'getFinalColor',
        'perf' => 'getPerf',
        'direction' => 'getDirection',
        'initial_fen' => 'getInitialFen',
        'rematch_of' => 'getRematchOf',
        'decline_reason' => 'getDeclineReason',
        'decline_reason_key' => 'getDeclineReasonKey'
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

    public const DIRECTION_IN = 'in';
    public const DIRECTION_OUT = 'out';
    public const DECLINE_REASON_KEY_GENERIC = 'generic';
    public const DECLINE_REASON_KEY_LATER = 'later';
    public const DECLINE_REASON_KEY_TOOFAST = 'toofast';
    public const DECLINE_REASON_KEY_TOOSLOW = 'tooslow';
    public const DECLINE_REASON_KEY_TIMECONTROL = 'timecontrol';
    public const DECLINE_REASON_KEY_RATED = 'rated';
    public const DECLINE_REASON_KEY_CASUAL = 'casual';
    public const DECLINE_REASON_KEY_STANDARD = 'standard';
    public const DECLINE_REASON_KEY_VARIANT = 'variant';
    public const DECLINE_REASON_KEY_NOBOT = 'nobot';
    public const DECLINE_REASON_KEY_ONLYBOT = 'onlybot';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getDirectionAllowableValues()
    {
        return [
            self::DIRECTION_IN,
            self::DIRECTION_OUT,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getDeclineReasonKeyAllowableValues()
    {
        return [
            self::DECLINE_REASON_KEY_GENERIC,
            self::DECLINE_REASON_KEY_LATER,
            self::DECLINE_REASON_KEY_TOOFAST,
            self::DECLINE_REASON_KEY_TOOSLOW,
            self::DECLINE_REASON_KEY_TIMECONTROL,
            self::DECLINE_REASON_KEY_RATED,
            self::DECLINE_REASON_KEY_CASUAL,
            self::DECLINE_REASON_KEY_STANDARD,
            self::DECLINE_REASON_KEY_VARIANT,
            self::DECLINE_REASON_KEY_NOBOT,
            self::DECLINE_REASON_KEY_ONLYBOT,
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
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('url', $data ?? [], null);
        $this->setIfExists('status', $data ?? [], null);
        $this->setIfExists('challenger', $data ?? [], null);
        $this->setIfExists('dest_user', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('speed', $data ?? [], null);
        $this->setIfExists('time_control', $data ?? [], null);
        $this->setIfExists('color', $data ?? [], null);
        $this->setIfExists('final_color', $data ?? [], null);
        $this->setIfExists('perf', $data ?? [], null);
        $this->setIfExists('direction', $data ?? [], null);
        $this->setIfExists('initial_fen', $data ?? [], null);
        $this->setIfExists('rematch_of', $data ?? [], null);
        $this->setIfExists('decline_reason', $data ?? [], null);
        $this->setIfExists('decline_reason_key', $data ?? [], null);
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

        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if ($this->container['url'] === null) {
            $invalidProperties[] = "'url' can't be null";
        }
        if ($this->container['status'] === null) {
            $invalidProperties[] = "'status' can't be null";
        }
        if ($this->container['challenger'] === null) {
            $invalidProperties[] = "'challenger' can't be null";
        }
        if ($this->container['dest_user'] === null) {
            $invalidProperties[] = "'dest_user' can't be null";
        }
        if ($this->container['variant'] === null) {
            $invalidProperties[] = "'variant' can't be null";
        }
        if ($this->container['rated'] === null) {
            $invalidProperties[] = "'rated' can't be null";
        }
        if ($this->container['speed'] === null) {
            $invalidProperties[] = "'speed' can't be null";
        }
        if ($this->container['time_control'] === null) {
            $invalidProperties[] = "'time_control' can't be null";
        }
        if ($this->container['color'] === null) {
            $invalidProperties[] = "'color' can't be null";
        }
        if ($this->container['perf'] === null) {
            $invalidProperties[] = "'perf' can't be null";
        }
        $allowedValues = $this->getDirectionAllowableValues();
        if (!is_null($this->container['direction']) && !in_array($this->container['direction'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'direction', must be one of '%s'",
                $this->container['direction'],
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['decline_reason'] === null) {
            $invalidProperties[] = "'decline_reason' can't be null";
        }
        if ($this->container['decline_reason_key'] === null) {
            $invalidProperties[] = "'decline_reason_key' can't be null";
        }
        $allowedValues = $this->getDeclineReasonKeyAllowableValues();
        if (!is_null($this->container['decline_reason_key']) && !in_array($this->container['decline_reason_key'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'decline_reason_key', must be one of '%s'",
                $this->container['decline_reason_key'],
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
     * Gets id
     *
     * @return string
     */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param string $id id
     *
     * @return self
     */
    public function setId($id)
    {
        if (is_null($id)) {
            throw new \InvalidArgumentException('non-nullable id cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Gets url
     *
     * @return string
     */
    public function getUrl()
    {
        return $this->container['url'];
    }

    /**
     * Sets url
     *
     * @param string $url url
     *
     * @return self
     */
    public function setUrl($url)
    {
        if (is_null($url)) {
            throw new \InvalidArgumentException('non-nullable url cannot be null');
        }
        $this->container['url'] = $url;

        return $this;
    }

    /**
     * Gets status
     *
     * @return \Lichess\Model\ChallengeStatus
     */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
     * Sets status
     *
     * @param \Lichess\Model\ChallengeStatus $status status
     *
     * @return self
     */
    public function setStatus($status)
    {
        if (is_null($status)) {
            throw new \InvalidArgumentException('non-nullable status cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * Gets challenger
     *
     * @return \Lichess\Model\ChallengeUser
     */
    public function getChallenger()
    {
        return $this->container['challenger'];
    }

    /**
     * Sets challenger
     *
     * @param \Lichess\Model\ChallengeUser $challenger challenger
     *
     * @return self
     */
    public function setChallenger($challenger)
    {
        if (is_null($challenger)) {
            throw new \InvalidArgumentException('non-nullable challenger cannot be null');
        }
        $this->container['challenger'] = $challenger;

        return $this;
    }

    /**
     * Gets dest_user
     *
     * @return \Lichess\Model\ChallengeUser
     */
    public function getDestUser()
    {
        return $this->container['dest_user'];
    }

    /**
     * Sets dest_user
     *
     * @param \Lichess\Model\ChallengeUser $dest_user dest_user
     *
     * @return self
     */
    public function setDestUser($dest_user)
    {
        if (is_null($dest_user)) {
            throw new \InvalidArgumentException('non-nullable dest_user cannot be null');
        }
        $this->container['dest_user'] = $dest_user;

        return $this;
    }

    /**
     * Gets variant
     *
     * @return \Lichess\Model\Variant
     */
    public function getVariant()
    {
        return $this->container['variant'];
    }

    /**
     * Sets variant
     *
     * @param \Lichess\Model\Variant $variant variant
     *
     * @return self
     */
    public function setVariant($variant)
    {
        if (is_null($variant)) {
            throw new \InvalidArgumentException('non-nullable variant cannot be null');
        }
        $this->container['variant'] = $variant;

        return $this;
    }

    /**
     * Gets rated
     *
     * @return bool
     */
    public function getRated()
    {
        return $this->container['rated'];
    }

    /**
     * Sets rated
     *
     * @param bool $rated rated
     *
     * @return self
     */
    public function setRated($rated)
    {
        if (is_null($rated)) {
            throw new \InvalidArgumentException('non-nullable rated cannot be null');
        }
        $this->container['rated'] = $rated;

        return $this;
    }

    /**
     * Gets speed
     *
     * @return \Lichess\Model\Speed
     */
    public function getSpeed()
    {
        return $this->container['speed'];
    }

    /**
     * Sets speed
     *
     * @param \Lichess\Model\Speed $speed speed
     *
     * @return self
     */
    public function setSpeed($speed)
    {
        if (is_null($speed)) {
            throw new \InvalidArgumentException('non-nullable speed cannot be null');
        }
        $this->container['speed'] = $speed;

        return $this;
    }

    /**
     * Gets time_control
     *
     * @return \Lichess\Model\TimeControl
     */
    public function getTimeControl()
    {
        return $this->container['time_control'];
    }

    /**
     * Sets time_control
     *
     * @param \Lichess\Model\TimeControl $time_control time_control
     *
     * @return self
     */
    public function setTimeControl($time_control)
    {
        if (is_null($time_control)) {
            throw new \InvalidArgumentException('non-nullable time_control cannot be null');
        }
        $this->container['time_control'] = $time_control;

        return $this;
    }

    /**
     * Gets color
     *
     * @return \Lichess\Model\ChallengeColor
     */
    public function getColor()
    {
        return $this->container['color'];
    }

    /**
     * Sets color
     *
     * @param \Lichess\Model\ChallengeColor $color color
     *
     * @return self
     */
    public function setColor($color)
    {
        if (is_null($color)) {
            throw new \InvalidArgumentException('non-nullable color cannot be null');
        }
        $this->container['color'] = $color;

        return $this;
    }

    /**
     * Gets final_color
     *
     * @return \Lichess\Model\GameColor|null
     */
    public function getFinalColor()
    {
        return $this->container['final_color'];
    }

    /**
     * Sets final_color
     *
     * @param \Lichess\Model\GameColor|null $final_color final_color
     *
     * @return self
     */
    public function setFinalColor($final_color)
    {
        if (is_null($final_color)) {
            throw new \InvalidArgumentException('non-nullable final_color cannot be null');
        }
        $this->container['final_color'] = $final_color;

        return $this;
    }

    /**
     * Gets perf
     *
     * @return \Lichess\Model\ChallengeJsonPerf
     */
    public function getPerf()
    {
        return $this->container['perf'];
    }

    /**
     * Sets perf
     *
     * @param \Lichess\Model\ChallengeJsonPerf $perf perf
     *
     * @return self
     */
    public function setPerf($perf)
    {
        if (is_null($perf)) {
            throw new \InvalidArgumentException('non-nullable perf cannot be null');
        }
        $this->container['perf'] = $perf;

        return $this;
    }

    /**
     * Gets direction
     *
     * @return string|null
     */
    public function getDirection()
    {
        return $this->container['direction'];
    }

    /**
     * Sets direction
     *
     * @param string|null $direction direction
     *
     * @return self
     */
    public function setDirection($direction)
    {
        if (is_null($direction)) {
            throw new \InvalidArgumentException('non-nullable direction cannot be null');
        }
        $allowedValues = $this->getDirectionAllowableValues();
        if (!in_array($direction, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'direction', must be one of '%s'",
                    $direction,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['direction'] = $direction;

        return $this;
    }

    /**
     * Gets initial_fen
     *
     * @return string|null
     */
    public function getInitialFen()
    {
        return $this->container['initial_fen'];
    }

    /**
     * Sets initial_fen
     *
     * @param string|null $initial_fen initial_fen
     *
     * @return self
     */
    public function setInitialFen($initial_fen)
    {
        if (is_null($initial_fen)) {
            throw new \InvalidArgumentException('non-nullable initial_fen cannot be null');
        }
        $this->container['initial_fen'] = $initial_fen;

        return $this;
    }

    /**
     * Gets rematch_of
     *
     * @return string|null
     */
    public function getRematchOf()
    {
        return $this->container['rematch_of'];
    }

    /**
     * Sets rematch_of
     *
     * @param string|null $rematch_of rematch_of
     *
     * @return self
     */
    public function setRematchOf($rematch_of)
    {
        if (is_null($rematch_of)) {
            throw new \InvalidArgumentException('non-nullable rematch_of cannot be null');
        }
        $this->container['rematch_of'] = $rematch_of;

        return $this;
    }

    /**
     * Gets decline_reason
     *
     * @return string
     */
    public function getDeclineReason()
    {
        return $this->container['decline_reason'];
    }

    /**
     * Sets decline_reason
     *
     * @param string $decline_reason Human readable, possibly translated reason why the challenge was declined.
     *
     * @return self
     */
    public function setDeclineReason($decline_reason)
    {
        if (is_null($decline_reason)) {
            throw new \InvalidArgumentException('non-nullable decline_reason cannot be null');
        }
        $this->container['decline_reason'] = $decline_reason;

        return $this;
    }

    /**
     * Gets decline_reason_key
     *
     * @return string
     */
    public function getDeclineReasonKey()
    {
        return $this->container['decline_reason_key'];
    }

    /**
     * Sets decline_reason_key
     *
     * @param string $decline_reason_key Untranslated, computer-matchable reason why the challenge was declined.
     *
     * @return self
     */
    public function setDeclineReasonKey($decline_reason_key)
    {
        if (is_null($decline_reason_key)) {
            throw new \InvalidArgumentException('non-nullable decline_reason_key cannot be null');
        }
        $allowedValues = $this->getDeclineReasonKeyAllowableValues();
        if (!in_array($decline_reason_key, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'decline_reason_key', must be one of '%s'",
                    $decline_reason_key,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['decline_reason_key'] = $decline_reason_key;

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


