<?php
/**
 * Count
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
 * Count Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class Count implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'Count';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'all' => 'int',
        'rated' => 'int',
        'ai' => 'int',
        'draw' => 'int',
        'draw_h' => 'int',
        'loss' => 'int',
        'loss_h' => 'int',
        'win' => 'int',
        'win_h' => 'int',
        'bookmark' => 'int',
        'playing' => 'int',
        'import' => 'int',
        'me' => 'int'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'all' => null,
        'rated' => null,
        'ai' => null,
        'draw' => null,
        'draw_h' => null,
        'loss' => null,
        'loss_h' => null,
        'win' => null,
        'win_h' => null,
        'bookmark' => null,
        'playing' => null,
        'import' => null,
        'me' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'all' => false,
        'rated' => false,
        'ai' => false,
        'draw' => false,
        'draw_h' => false,
        'loss' => false,
        'loss_h' => false,
        'win' => false,
        'win_h' => false,
        'bookmark' => false,
        'playing' => false,
        'import' => false,
        'me' => false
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
        'all' => 'all',
        'rated' => 'rated',
        'ai' => 'ai',
        'draw' => 'draw',
        'draw_h' => 'drawH',
        'loss' => 'loss',
        'loss_h' => 'lossH',
        'win' => 'win',
        'win_h' => 'winH',
        'bookmark' => 'bookmark',
        'playing' => 'playing',
        'import' => 'import',
        'me' => 'me'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'all' => 'setAll',
        'rated' => 'setRated',
        'ai' => 'setAi',
        'draw' => 'setDraw',
        'draw_h' => 'setDrawH',
        'loss' => 'setLoss',
        'loss_h' => 'setLossH',
        'win' => 'setWin',
        'win_h' => 'setWinH',
        'bookmark' => 'setBookmark',
        'playing' => 'setPlaying',
        'import' => 'setImport',
        'me' => 'setMe'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'all' => 'getAll',
        'rated' => 'getRated',
        'ai' => 'getAi',
        'draw' => 'getDraw',
        'draw_h' => 'getDrawH',
        'loss' => 'getLoss',
        'loss_h' => 'getLossH',
        'win' => 'getWin',
        'win_h' => 'getWinH',
        'bookmark' => 'getBookmark',
        'playing' => 'getPlaying',
        'import' => 'getImport',
        'me' => 'getMe'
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
        $this->setIfExists('all', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('ai', $data ?? [], null);
        $this->setIfExists('draw', $data ?? [], null);
        $this->setIfExists('draw_h', $data ?? [], null);
        $this->setIfExists('loss', $data ?? [], null);
        $this->setIfExists('loss_h', $data ?? [], null);
        $this->setIfExists('win', $data ?? [], null);
        $this->setIfExists('win_h', $data ?? [], null);
        $this->setIfExists('bookmark', $data ?? [], null);
        $this->setIfExists('playing', $data ?? [], null);
        $this->setIfExists('import', $data ?? [], null);
        $this->setIfExists('me', $data ?? [], null);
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

        if ($this->container['all'] === null) {
            $invalidProperties[] = "'all' can't be null";
        }
        if ($this->container['rated'] === null) {
            $invalidProperties[] = "'rated' can't be null";
        }
        if ($this->container['draw'] === null) {
            $invalidProperties[] = "'draw' can't be null";
        }
        if ($this->container['loss'] === null) {
            $invalidProperties[] = "'loss' can't be null";
        }
        if ($this->container['win'] === null) {
            $invalidProperties[] = "'win' can't be null";
        }
        if ($this->container['bookmark'] === null) {
            $invalidProperties[] = "'bookmark' can't be null";
        }
        if ($this->container['playing'] === null) {
            $invalidProperties[] = "'playing' can't be null";
        }
        if ($this->container['import'] === null) {
            $invalidProperties[] = "'import' can't be null";
        }
        if ($this->container['me'] === null) {
            $invalidProperties[] = "'me' can't be null";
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
     * Gets all
     *
     * @return int
     */
    public function getAll()
    {
        return $this->container['all'];
    }

    /**
     * Sets all
     *
     * @param int $all all
     *
     * @return self
     */
    public function setAll($all)
    {
        if (is_null($all)) {
            throw new \InvalidArgumentException('non-nullable all cannot be null');
        }
        $this->container['all'] = $all;

        return $this;
    }

    /**
     * Gets rated
     *
     * @return int
     */
    public function getRated()
    {
        return $this->container['rated'];
    }

    /**
     * Sets rated
     *
     * @param int $rated rated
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
     * Gets ai
     *
     * @return int|null
     */
    public function getAi()
    {
        return $this->container['ai'];
    }

    /**
     * Sets ai
     *
     * @param int|null $ai ai
     *
     * @return self
     */
    public function setAi($ai)
    {
        if (is_null($ai)) {
            throw new \InvalidArgumentException('non-nullable ai cannot be null');
        }
        $this->container['ai'] = $ai;

        return $this;
    }

    /**
     * Gets draw
     *
     * @return int
     */
    public function getDraw()
    {
        return $this->container['draw'];
    }

    /**
     * Sets draw
     *
     * @param int $draw draw
     *
     * @return self
     */
    public function setDraw($draw)
    {
        if (is_null($draw)) {
            throw new \InvalidArgumentException('non-nullable draw cannot be null');
        }
        $this->container['draw'] = $draw;

        return $this;
    }

    /**
     * Gets draw_h
     *
     * @return int|null
     */
    public function getDrawH()
    {
        return $this->container['draw_h'];
    }

    /**
     * Sets draw_h
     *
     * @param int|null $draw_h draw_h
     *
     * @return self
     */
    public function setDrawH($draw_h)
    {
        if (is_null($draw_h)) {
            throw new \InvalidArgumentException('non-nullable draw_h cannot be null');
        }
        $this->container['draw_h'] = $draw_h;

        return $this;
    }

    /**
     * Gets loss
     *
     * @return int
     */
    public function getLoss()
    {
        return $this->container['loss'];
    }

    /**
     * Sets loss
     *
     * @param int $loss loss
     *
     * @return self
     */
    public function setLoss($loss)
    {
        if (is_null($loss)) {
            throw new \InvalidArgumentException('non-nullable loss cannot be null');
        }
        $this->container['loss'] = $loss;

        return $this;
    }

    /**
     * Gets loss_h
     *
     * @return int|null
     */
    public function getLossH()
    {
        return $this->container['loss_h'];
    }

    /**
     * Sets loss_h
     *
     * @param int|null $loss_h loss_h
     *
     * @return self
     */
    public function setLossH($loss_h)
    {
        if (is_null($loss_h)) {
            throw new \InvalidArgumentException('non-nullable loss_h cannot be null');
        }
        $this->container['loss_h'] = $loss_h;

        return $this;
    }

    /**
     * Gets win
     *
     * @return int
     */
    public function getWin()
    {
        return $this->container['win'];
    }

    /**
     * Sets win
     *
     * @param int $win win
     *
     * @return self
     */
    public function setWin($win)
    {
        if (is_null($win)) {
            throw new \InvalidArgumentException('non-nullable win cannot be null');
        }
        $this->container['win'] = $win;

        return $this;
    }

    /**
     * Gets win_h
     *
     * @return int|null
     */
    public function getWinH()
    {
        return $this->container['win_h'];
    }

    /**
     * Sets win_h
     *
     * @param int|null $win_h win_h
     *
     * @return self
     */
    public function setWinH($win_h)
    {
        if (is_null($win_h)) {
            throw new \InvalidArgumentException('non-nullable win_h cannot be null');
        }
        $this->container['win_h'] = $win_h;

        return $this;
    }

    /**
     * Gets bookmark
     *
     * @return int
     */
    public function getBookmark()
    {
        return $this->container['bookmark'];
    }

    /**
     * Sets bookmark
     *
     * @param int $bookmark bookmark
     *
     * @return self
     */
    public function setBookmark($bookmark)
    {
        if (is_null($bookmark)) {
            throw new \InvalidArgumentException('non-nullable bookmark cannot be null');
        }
        $this->container['bookmark'] = $bookmark;

        return $this;
    }

    /**
     * Gets playing
     *
     * @return int
     */
    public function getPlaying()
    {
        return $this->container['playing'];
    }

    /**
     * Sets playing
     *
     * @param int $playing playing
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
     * Gets import
     *
     * @return int
     */
    public function getImport()
    {
        return $this->container['import'];
    }

    /**
     * Sets import
     *
     * @param int $import import
     *
     * @return self
     */
    public function setImport($import)
    {
        if (is_null($import)) {
            throw new \InvalidArgumentException('non-nullable import cannot be null');
        }
        $this->container['import'] = $import;

        return $this;
    }

    /**
     * Gets me
     *
     * @return int
     */
    public function getMe()
    {
        return $this->container['me'];
    }

    /**
     * Sets me
     *
     * @param int $me me
     *
     * @return self
     */
    public function setMe($me)
    {
        if (is_null($me)) {
            throw new \InvalidArgumentException('non-nullable me cannot be null');
        }
        $this->container['me'] = $me;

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


