<?php
/**
 * UserExtended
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
 * UserExtended Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class UserExtended implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'UserExtended';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'id' => 'string',
        'username' => 'string',
        'perfs' => '\Lichess\Model\Perfs',
        'title' => '\Lichess\Model\Title',
        'flair' => 'string',
        'created_at' => 'int',
        'disabled' => 'bool',
        'tos_violation' => 'bool',
        'profile' => '\Lichess\Model\Profile',
        'seen_at' => 'int',
        'play_time' => '\Lichess\Model\PlayTime',
        'patron' => 'bool',
        'patron_color' => 'int',
        'verified' => 'bool',
        'url' => 'string',
        'playing' => 'string',
        'count' => '\Lichess\Model\Count',
        'streaming' => 'bool',
        'streamer' => '\Lichess\Model\UserStreamer',
        'followable' => 'bool',
        'following' => 'bool',
        'blocking' => 'bool'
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
        'username' => null,
        'perfs' => null,
        'title' => null,
        'flair' => null,
        'created_at' => 'int64',
        'disabled' => null,
        'tos_violation' => null,
        'profile' => null,
        'seen_at' => 'int64',
        'play_time' => null,
        'patron' => null,
        'patron_color' => null,
        'verified' => null,
        'url' => 'uri',
        'playing' => 'uri',
        'count' => null,
        'streaming' => null,
        'streamer' => null,
        'followable' => null,
        'following' => null,
        'blocking' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'id' => false,
        'username' => false,
        'perfs' => false,
        'title' => false,
        'flair' => false,
        'created_at' => false,
        'disabled' => false,
        'tos_violation' => false,
        'profile' => false,
        'seen_at' => false,
        'play_time' => false,
        'patron' => false,
        'patron_color' => false,
        'verified' => false,
        'url' => false,
        'playing' => false,
        'count' => false,
        'streaming' => false,
        'streamer' => false,
        'followable' => false,
        'following' => false,
        'blocking' => false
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
        'username' => 'username',
        'perfs' => 'perfs',
        'title' => 'title',
        'flair' => 'flair',
        'created_at' => 'createdAt',
        'disabled' => 'disabled',
        'tos_violation' => 'tosViolation',
        'profile' => 'profile',
        'seen_at' => 'seenAt',
        'play_time' => 'playTime',
        'patron' => 'patron',
        'patron_color' => 'patronColor',
        'verified' => 'verified',
        'url' => 'url',
        'playing' => 'playing',
        'count' => 'count',
        'streaming' => 'streaming',
        'streamer' => 'streamer',
        'followable' => 'followable',
        'following' => 'following',
        'blocking' => 'blocking'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'id' => 'setId',
        'username' => 'setUsername',
        'perfs' => 'setPerfs',
        'title' => 'setTitle',
        'flair' => 'setFlair',
        'created_at' => 'setCreatedAt',
        'disabled' => 'setDisabled',
        'tos_violation' => 'setTosViolation',
        'profile' => 'setProfile',
        'seen_at' => 'setSeenAt',
        'play_time' => 'setPlayTime',
        'patron' => 'setPatron',
        'patron_color' => 'setPatronColor',
        'verified' => 'setVerified',
        'url' => 'setUrl',
        'playing' => 'setPlaying',
        'count' => 'setCount',
        'streaming' => 'setStreaming',
        'streamer' => 'setStreamer',
        'followable' => 'setFollowable',
        'following' => 'setFollowing',
        'blocking' => 'setBlocking'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'id' => 'getId',
        'username' => 'getUsername',
        'perfs' => 'getPerfs',
        'title' => 'getTitle',
        'flair' => 'getFlair',
        'created_at' => 'getCreatedAt',
        'disabled' => 'getDisabled',
        'tos_violation' => 'getTosViolation',
        'profile' => 'getProfile',
        'seen_at' => 'getSeenAt',
        'play_time' => 'getPlayTime',
        'patron' => 'getPatron',
        'patron_color' => 'getPatronColor',
        'verified' => 'getVerified',
        'url' => 'getUrl',
        'playing' => 'getPlaying',
        'count' => 'getCount',
        'streaming' => 'getStreaming',
        'streamer' => 'getStreamer',
        'followable' => 'getFollowable',
        'following' => 'getFollowing',
        'blocking' => 'getBlocking'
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
        $this->setIfExists('username', $data ?? [], null);
        $this->setIfExists('perfs', $data ?? [], null);
        $this->setIfExists('title', $data ?? [], null);
        $this->setIfExists('flair', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('disabled', $data ?? [], null);
        $this->setIfExists('tos_violation', $data ?? [], null);
        $this->setIfExists('profile', $data ?? [], null);
        $this->setIfExists('seen_at', $data ?? [], null);
        $this->setIfExists('play_time', $data ?? [], null);
        $this->setIfExists('patron', $data ?? [], null);
        $this->setIfExists('patron_color', $data ?? [], null);
        $this->setIfExists('verified', $data ?? [], null);
        $this->setIfExists('url', $data ?? [], null);
        $this->setIfExists('playing', $data ?? [], null);
        $this->setIfExists('count', $data ?? [], null);
        $this->setIfExists('streaming', $data ?? [], null);
        $this->setIfExists('streamer', $data ?? [], null);
        $this->setIfExists('followable', $data ?? [], null);
        $this->setIfExists('following', $data ?? [], null);
        $this->setIfExists('blocking', $data ?? [], null);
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
        if ($this->container['username'] === null) {
            $invalidProperties[] = "'username' can't be null";
        }
        if (!is_null($this->container['patron_color']) && ($this->container['patron_color'] > 10)) {
            $invalidProperties[] = "invalid value for 'patron_color', must be smaller than or equal to 10.";
        }

        if (!is_null($this->container['patron_color']) && ($this->container['patron_color'] < 1)) {
            $invalidProperties[] = "invalid value for 'patron_color', must be bigger than or equal to 1.";
        }

        if ($this->container['url'] === null) {
            $invalidProperties[] = "'url' can't be null";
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
     * Gets username
     *
     * @return string
     */
    public function getUsername()
    {
        return $this->container['username'];
    }

    /**
     * Sets username
     *
     * @param string $username username
     *
     * @return self
     */
    public function setUsername($username)
    {
        if (is_null($username)) {
            throw new \InvalidArgumentException('non-nullable username cannot be null');
        }
        $this->container['username'] = $username;

        return $this;
    }

    /**
     * Gets perfs
     *
     * @return \Lichess\Model\Perfs|null
     */
    public function getPerfs()
    {
        return $this->container['perfs'];
    }

    /**
     * Sets perfs
     *
     * @param \Lichess\Model\Perfs|null $perfs perfs
     *
     * @return self
     */
    public function setPerfs($perfs)
    {
        if (is_null($perfs)) {
            throw new \InvalidArgumentException('non-nullable perfs cannot be null');
        }
        $this->container['perfs'] = $perfs;

        return $this;
    }

    /**
     * Gets title
     *
     * @return \Lichess\Model\Title|null
     */
    public function getTitle()
    {
        return $this->container['title'];
    }

    /**
     * Sets title
     *
     * @param \Lichess\Model\Title|null $title title
     *
     * @return self
     */
    public function setTitle($title)
    {
        if (is_null($title)) {
            throw new \InvalidArgumentException('non-nullable title cannot be null');
        }
        $this->container['title'] = $title;

        return $this;
    }

    /**
     * Gets flair
     *
     * @return string|null
     */
    public function getFlair()
    {
        return $this->container['flair'];
    }

    /**
     * Sets flair
     *
     * @param string|null $flair See [available flair list and images](https://github.com/lichess-org/lila/tree/master/public/flair)
     *
     * @return self
     */
    public function setFlair($flair)
    {
        if (is_null($flair)) {
            throw new \InvalidArgumentException('non-nullable flair cannot be null');
        }
        $this->container['flair'] = $flair;

        return $this;
    }

    /**
     * Gets created_at
     *
     * @return int|null
     */
    public function getCreatedAt()
    {
        return $this->container['created_at'];
    }

    /**
     * Sets created_at
     *
     * @param int|null $created_at created_at
     *
     * @return self
     */
    public function setCreatedAt($created_at)
    {
        if (is_null($created_at)) {
            throw new \InvalidArgumentException('non-nullable created_at cannot be null');
        }
        $this->container['created_at'] = $created_at;

        return $this;
    }

    /**
     * Gets disabled
     *
     * @return bool|null
     */
    public function getDisabled()
    {
        return $this->container['disabled'];
    }

    /**
     * Sets disabled
     *
     * @param bool|null $disabled only appears if a user's account is closed
     *
     * @return self
     */
    public function setDisabled($disabled)
    {
        if (is_null($disabled)) {
            throw new \InvalidArgumentException('non-nullable disabled cannot be null');
        }
        $this->container['disabled'] = $disabled;

        return $this;
    }

    /**
     * Gets tos_violation
     *
     * @return bool|null
     */
    public function getTosViolation()
    {
        return $this->container['tos_violation'];
    }

    /**
     * Sets tos_violation
     *
     * @param bool|null $tos_violation only appears if a user's account is marked for the violation of [Lichess TOS](https://lichess.org/terms-of-service)
     *
     * @return self
     */
    public function setTosViolation($tos_violation)
    {
        if (is_null($tos_violation)) {
            throw new \InvalidArgumentException('non-nullable tos_violation cannot be null');
        }
        $this->container['tos_violation'] = $tos_violation;

        return $this;
    }

    /**
     * Gets profile
     *
     * @return \Lichess\Model\Profile|null
     */
    public function getProfile()
    {
        return $this->container['profile'];
    }

    /**
     * Sets profile
     *
     * @param \Lichess\Model\Profile|null $profile profile
     *
     * @return self
     */
    public function setProfile($profile)
    {
        if (is_null($profile)) {
            throw new \InvalidArgumentException('non-nullable profile cannot be null');
        }
        $this->container['profile'] = $profile;

        return $this;
    }

    /**
     * Gets seen_at
     *
     * @return int|null
     */
    public function getSeenAt()
    {
        return $this->container['seen_at'];
    }

    /**
     * Sets seen_at
     *
     * @param int|null $seen_at seen_at
     *
     * @return self
     */
    public function setSeenAt($seen_at)
    {
        if (is_null($seen_at)) {
            throw new \InvalidArgumentException('non-nullable seen_at cannot be null');
        }
        $this->container['seen_at'] = $seen_at;

        return $this;
    }

    /**
     * Gets play_time
     *
     * @return \Lichess\Model\PlayTime|null
     */
    public function getPlayTime()
    {
        return $this->container['play_time'];
    }

    /**
     * Sets play_time
     *
     * @param \Lichess\Model\PlayTime|null $play_time play_time
     *
     * @return self
     */
    public function setPlayTime($play_time)
    {
        if (is_null($play_time)) {
            throw new \InvalidArgumentException('non-nullable play_time cannot be null');
        }
        $this->container['play_time'] = $play_time;

        return $this;
    }

    /**
     * Gets patron
     *
     * @return bool|null
     * @deprecated
     */
    public function getPatron()
    {
        return $this->container['patron'];
    }

    /**
     * Sets patron
     *
     * @param bool|null $patron Use patronColor value instead to determine if player is a patron.
     *
     * @return self
     * @deprecated
     */
    public function setPatron($patron)
    {
        if (is_null($patron)) {
            throw new \InvalidArgumentException('non-nullable patron cannot be null');
        }
        $this->container['patron'] = $patron;

        return $this;
    }

    /**
     * Gets patron_color
     *
     * @return int|null
     */
    public function getPatronColor()
    {
        return $this->container['patron_color'];
    }

    /**
     * Sets patron_color
     *
     * @param int|null $patron_color Players can choose a color for their Patron wings. See [here for the color mappings](https://github.com/lichess-org/lila/blob/master/ui/lib/css/abstract/_patron-colors.scss).  The presence of this field indicates the player is an active Patron.
     *
     * @return self
     */
    public function setPatronColor($patron_color)
    {
        if (is_null($patron_color)) {
            throw new \InvalidArgumentException('non-nullable patron_color cannot be null');
        }

        if (($patron_color > 10)) {
            throw new \InvalidArgumentException('invalid value for $patron_color when calling UserExtended., must be smaller than or equal to 10.');
        }
        if (($patron_color < 1)) {
            throw new \InvalidArgumentException('invalid value for $patron_color when calling UserExtended., must be bigger than or equal to 1.');
        }

        $this->container['patron_color'] = $patron_color;

        return $this;
    }

    /**
     * Gets verified
     *
     * @return bool|null
     */
    public function getVerified()
    {
        return $this->container['verified'];
    }

    /**
     * Sets verified
     *
     * @param bool|null $verified verified
     *
     * @return self
     */
    public function setVerified($verified)
    {
        if (is_null($verified)) {
            throw new \InvalidArgumentException('non-nullable verified cannot be null');
        }
        $this->container['verified'] = $verified;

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
     * Gets playing
     *
     * @return string|null
     */
    public function getPlaying()
    {
        return $this->container['playing'];
    }

    /**
     * Sets playing
     *
     * @param string|null $playing playing
     *
     * @return self
     */
    public function setPlaying($playing)
    {
        if (is_null($playing)) {
            throw new \InvalidArgumentException('non-nullable playing cannot be null');
        }
        $this->container['playing'] = $playing;

        return $this;
    }

    /**
     * Gets count
     *
     * @return \Lichess\Model\Count|null
     */
    public function getCount()
    {
        return $this->container['count'];
    }

    /**
     * Sets count
     *
     * @param \Lichess\Model\Count|null $count count
     *
     * @return self
     */
    public function setCount($count)
    {
        if (is_null($count)) {
            throw new \InvalidArgumentException('non-nullable count cannot be null');
        }
        $this->container['count'] = $count;

        return $this;
    }

    /**
     * Gets streaming
     *
     * @return bool|null
     */
    public function getStreaming()
    {
        return $this->container['streaming'];
    }

    /**
     * Sets streaming
     *
     * @param bool|null $streaming streaming
     *
     * @return self
     */
    public function setStreaming($streaming)
    {
        if (is_null($streaming)) {
            throw new \InvalidArgumentException('non-nullable streaming cannot be null');
        }
        $this->container['streaming'] = $streaming;

        return $this;
    }

    /**
     * Gets streamer
     *
     * @return \Lichess\Model\UserStreamer|null
     */
    public function getStreamer()
    {
        return $this->container['streamer'];
    }

    /**
     * Sets streamer
     *
     * @param \Lichess\Model\UserStreamer|null $streamer streamer
     *
     * @return self
     */
    public function setStreamer($streamer)
    {
        if (is_null($streamer)) {
            throw new \InvalidArgumentException('non-nullable streamer cannot be null');
        }
        $this->container['streamer'] = $streamer;

        return $this;
    }

    /**
     * Gets followable
     *
     * @return bool|null
     */
    public function getFollowable()
    {
        return $this->container['followable'];
    }

    /**
     * Sets followable
     *
     * @param bool|null $followable only appears if the request is [authenticated with OAuth2](/#description/authentication)
     *
     * @return self
     */
    public function setFollowable($followable)
    {
        if (is_null($followable)) {
            throw new \InvalidArgumentException('non-nullable followable cannot be null');
        }
        $this->container['followable'] = $followable;

        return $this;
    }

    /**
     * Gets following
     *
     * @return bool|null
     */
    public function getFollowing()
    {
        return $this->container['following'];
    }

    /**
     * Sets following
     *
     * @param bool|null $following only appears if the request is [authenticated with OAuth2](/#description/authentication)
     *
     * @return self
     */
    public function setFollowing($following)
    {
        if (is_null($following)) {
            throw new \InvalidArgumentException('non-nullable following cannot be null');
        }
        $this->container['following'] = $following;

        return $this;
    }

    /**
     * Gets blocking
     *
     * @return bool|null
     */
    public function getBlocking()
    {
        return $this->container['blocking'];
    }

    /**
     * Sets blocking
     *
     * @param bool|null $blocking only appears if the request is [authenticated with OAuth2](/#description/authentication)
     *
     * @return self
     */
    public function setBlocking($blocking)
    {
        if (is_null($blocking)) {
            throw new \InvalidArgumentException('non-nullable blocking cannot be null');
        }
        $this->container['blocking'] = $blocking;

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


